<?php
// Copyright 2026 The terCAD team. All rights reserved.
// Use of this source code is governed by a CC BY-NC-ND 4.0 license that can be found in the LICENSE file.

namespace App\Services;

class ArenaParser extends UserParser
{
    public function train(string $html) {
        $train = [];
        preg_match_all("/addToContent\('(.+?'\s*,\s*'.+?'\s*,\s*'.+?'.+?)\);/", $html, $matches);
        foreach ($matches[1] as $match) {
            $parts = str_getcsv(trim($match), ',', "'");
            $parts = array_map('trim', $parts);
            if (count($parts) >= 16) {
                $train[] = [
                    'name' => trim($parts[0], "'"),
                    'img' => $parts[1],
                    'uid' => $parts[2],
                    'name2' => trim($parts[3], "'"),
                    'img2' => $parts[4],
                    'w1' => (int)$parts[5],
                    'percent' => (float)$parts[6],
                    'w2' => (int)$parts[7],
                    'w3' => (int)$parts[8],
                    'chck' => (bool)$parts[9],
                    'level' => (int)$parts[10],
                    'pid' => (int)$parts[11],
                    'type' => $parts[12],
                    'level2' => (int)$parts[13],
                    'type2' => $parts[14],
                    'uid2' => $parts[15],
                ];
            }
        }
        return ['train' => $train];
    }

    public function timer(string $html) {
        preg_match("/getPreTimerString\s*\(\s*(\d+)\s*,/", $html, $matches);
        $timer = isset($matches[1]) ? (int)$matches[1] : 0;
        preg_match("/Осталось перезапусков: <font color=F9FBA8><b>(\d+)<\/b><\/font>/", $html, $matches);
        $restarts = isset($matches[1]) ? (int)$matches[1] : 0;
        return ['timer' => $timer, 'restarts' => $restarts];
    }

    public function lodge(string $html) {
        preg_match("/<br\/>(За последние.+?)<div/u", $html, $matches);
        $stat = isset($matches[1]) ? trim($matches[1]) : '';
        preg_match("/var expMod\s*=\s*([^;]+);/", $html, $matches);
        $formula = isset($matches[1]) ? trim($matches[1]) : '';
        return ['stat' => $stat, 'formula' => $formula];
    }

    public function getHealthState(string $html) {
        preg_match("/nm\s*=\s*(\d+)\s*,\s*hm\s*=\s*(\d+)/", $html, $matches);
        if (!isset($matches[1], $matches[2])) {
            return ['hp_full' => 0, 'hp_current' => 0, 'hp_speed' => 0, 'hp_description' => ''];
        }
        preg_match("/sp\s*=\s*(\d+)/", $html, $spMatch);
        preg_match("/<CENTER>(.+?)<\/CENTER>/i", $html, $descMatches);
        $description = isset($descMatches[1]) ? trim(strip_tags($descMatches[1])) : '';
        return [
            'hp_full' => (int)$matches[1],
            'hp_current' => (int)$matches[2],
            'hp_speed' => (int)$spMatch[1],
            'hp_description' => $description
        ];
    }

    private function getArenaActions(string $html) {
        $accept = null;
        if (preg_match('/DoAct\(\\\\?"([^"\\\\]+)\\\\?"\);\'>согласны/u', $html, $matches)) {
            $accept = $matches[1];
        } elseif (preg_match('/DoAct\(\\\\?"([^"\\\\]+)\\\\?"\);\'>запустите/u', $html, $matches)) {
            $accept = $matches[1];
        }
        $decline = null;
        if (preg_match('/DoAct\(\\\\?"([^"\\\\]+)\\\\?"\);\'>откажетесь/u', $html, $matches)) {
            $decline = $matches[1];
        } elseif (preg_match('/отозвать свою заявку.*?DoAct\(\\\\?[\'"]([^\'"\\\\]+)\\\\?[\'"]\)/su', $html, $matches)) {
            $decline = $matches[1];
        }
        $create = str_contains($html, "class='selectControl'")
            || (bool)preg_match('/подать заявку.*?DoAct\(\\\\?[\'"]a=1\\\\?[\'"]\)/su', $html);
        return [
            'accept' => $accept,
            'decline' => $decline,
            'create' => $create,
        ];
    }

    public function getRingGroups(string $html, string $w) {
        $groups = [];
        preg_match_all('/x\(\'([^\']*)\'\)/', $html, $timeMatches, PREG_OFFSET_CAPTURE);
        $boundary = strpos($html, "arenaContent += '</TABLE>'");
        if ($boundary === false) {
            $boundary = strlen($html);
        }
        foreach ($timeMatches[1] as $index => [$time, $timePos]) {
            $segStart = $timePos;
            $segEnd = isset($timeMatches[1][$index + 1]) ? $timeMatches[1][$index + 1][1] : $boundary;
            $segment = substr($html, $segStart, $segEnd - $segStart);

            $calls = $this->extractBalancedArgs($segment, 'w(');
            if (empty($calls)) {
                continue;
            }
            $opponent = $this->parseUser($calls[0]['args'], $w);

            $enemy = '';
            $attack = null;
            if (isset($calls[1])) {
                $enemy = $this->parseUser($calls[1]['args'], $w);
                $conditionsSegment = substr($segment, $calls[1]['end']);
            } else {
                $conditionsSegment = substr($segment, $calls[0]['end']);
                if (preg_match('/<TD width=220>([^<]*)<td/isu', $conditionsSegment, $labelMatch) && trim($labelMatch[1]) !== '') {
                    $enemy = trim($labelMatch[1]);
                } elseif (preg_match('/DoAct\(\\\\?"([^"\\\\]+)\\\\?"\)/u', $conditionsSegment, $attackMatch)) {
                    $attack = $attackMatch[1];
                }
            }

            preg_match('/<td[^>]*>(.*?)<\/td><\/TR>/su', $conditionsSegment, $condMatch);
            $conditionsHtml = $condMatch[1] ?? '';
            $conditions = trim(str_replace('&nbsp;', '', strip_tags($conditionsHtml)));

            $groups[] = [
                'time' => $time,
                'opponent' => $opponent,
                'enemy' => $enemy,
                'attack' => $attack,
                'conditions' => $conditions,
                'withoutArt' => str_contains($conditionsHtml, 'woart.gif'),
            ];
        }

        return [
            ...$this->getArenaActions($html),
            'groups' => $groups,
        ];
    }

    private function extractMembers(string $segment, string $w): array {
        $calls = $this->extractBalancedArgs($segment, 'w(');
        if (empty($calls)) {
            return [];
        }
        $members = [];
        for ($j = 0; $j < count($calls); $j++) {
            $parts = str_getcsv(trim($calls[$j]['args']), ',', '"');
            $members[] = [
                'user' => $this->parseUser($calls[$j]['args'], $w),
                'cancel' => 'a=5&ex=' . $parts[1],
            ];
        }
        return $members;
    }

    private function extractStatus(string $segment) {
        preg_match(
            '/<img[^>]*src=[\'"]([^\'"]*\/images\/status\/[^\'"]+)[\'"]/i',
            $segment,
            $matches
        );
        return $matches[1] ?? '/images/status/status_red.gif';
    }

    private function extractAttackAction(string $html): ?string {
        if (preg_match(
            '~DoAct\([\'"]([^\'"]+)[\'"]\)[^<]*>\s*подать>>>\s*</A>~isu',
            $html,
            $match
        )) {
            return $match[1];
        }
        return null;
    }

    public function getChaosGroups(string $html, string $w): array {
        $groups = [];
        preg_match_all(
            '~<TR>\s*<TD\b[^>]*\bwidth\s*=\s*200[^>]*>.*?</TR>~isu',
            $html,
            $matches
        );
        foreach ($matches[0] as $segment) {
            preg_match(
                '~<img[^>]+alt=[\'"]Таймаут[\'"][^>]*>\s*(.*?)&nbsp;~isu',
                $segment,
                $matches
            );
            $state = trim($matches[1] ?? '?');
            $members = $this->extractMembers($segment, $w);
            $withoutArt = str_contains(
                $segment,
                '/images/miscellaneous/woart.gif'
            );

            $groups[] = [
                'state' => $state,
                'members' => $members,
                'even' => $this->extractStatus($segment),
                'withoutArt' => $withoutArt,
                'attack' => $this->extractAttackAction($segment),
            ];
        }
        return [
            ...$this->getArenaActions($html),
            'groups' => $groups,
        ];
    }

    public function getGroupGroups(string $html, string $w): array {
        $groups = [];
        $parts = explode('<TR><TD width=200 ROWSPAN=2 valign=middle>', $html);
        for ($i = 1; $i < count($parts); $i++) {
            $segment = $parts[$i];
            $time = '?';
            $withoutArt = false;
            if (preg_match(
                '~<img\b[^>]*\balt=[\'"]Таймаут[\'"][^>]*>\s*(.*?)&nbsp;~isu',
                $segment,
                $match
            )) {
                $time = strip_tags($match[1]);
                $withoutArt = str_contains(
                    $match[1],
                    '/images/miscellaneous/woart.gif'
                );
            }
            $players = [];
            if (preg_match_all(
                '~<TD\b[^>]*\bheight\s*=\s*[\'"]?20[\'"]?[^>]*>.*?</TD>~isu',
                $segment,
                $matches
            )) {
                $players = $matches[0];
            }
            $opponents = $this->extractMembers(
                $players[0] ?? '',
                $w
            );
            $enemies = $this->extractMembers(
                $players[1] ?? '',
                $w
            );
            $groups[] = [
                'time' => $time,
                'withoutArt' => $withoutArt,
                'opponents' => $opponents,
                'enemies' => $enemies,
                'even' => $this->extractStatus($segment),
                'attack' => $this->extractAttackAction($segment),
            ];
        }
        return [
            ...$this->getArenaActions($html),
            'groups' => $groups,
        ];
    }

    public function getMarathonSingle(string $html): array {
        $clean = function (string $text): string {
            $text = preg_replace('~<br\s*/?>~i', ' ', $text);
            $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            return trim(preg_replace('~\s+~u', ' ', $text));
        };
        $about = '';
        if (preg_match('~arenaContent\s*=\s*"(.*?)(?:<form\b|<table\b|";)~isu', $html, $match)) {
            $about = $clean($match[1]);
        }
        $step = '';
        if (preg_match('~arenaContent\s*=\s*".*</table>(.*?)";~isu', $html, $match)) {
            $step = $clean($match[1]);
        }
        return [
            'about' => $about,
            'step' => $step,
        ];
    }

    public function getMarathonGroup(string $html, string $w): array {
        $groups = [];
        preg_match_all(
            '~<TABLE\b[^>]*\bclass\s*=\s*[\'"]?table[\'"]?[^>]*>.*?</TABLE>~isu',
            $html,
            $matches
        );
        foreach ($matches[0] as $segment) {
            $members = $this->extractMembers($segment, $w);
            if (empty($members)) {
                continue;
            }
            $groups[] = [
                'opponents' => $members,
                'even' => $this->extractStatus($segment),
                'attack' => $this->extractAttackAction($segment),
            ];
        }
        return [
            ...$this->getMarathonSingle($html),
            ...$this->getArenaActions($html),
            'groups' => $groups,
        ];
    }
}
