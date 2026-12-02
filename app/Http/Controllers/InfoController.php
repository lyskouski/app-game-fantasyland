<?php

// Copyright 2026 The terCAD team. All rights reserved.
// Use of this source code is governed by a CC BY-NC-ND 4.0 license that can be found in the LICENSE file.

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\InfoParser;
use Native\Mobile\Facades\Dialog;

final class InfoController extends Controller
{
    protected InfoParser $parser;

    public const OPTION = 'option';

    public const TYPE_STUFF = '0';

    public const TYPE_INFO = '1';

    public const TYPE_ARMY = '3';

    public const TYPE_DIARY = '4';

    public const TYPE_EFFECTS = '5';

    public const TYPE_RUNES = '6';

    public const TYPE_EFFECTS13 = '8';

    public const TYPE_RATINGS = '10';

    public function __construct()
    {
        parent::__construct();
        $this->parser = new InfoParser;
    }

    public function index()
    {
        $html = $this->get('cgi/show_info.php', []);

        return view('info', $this->parser->options($html));
    }

    public function effects13()
    {
        $get = request()->input();
        $data = [
            $get['type'] => $get['id'] ?? null,
        ];
        if ($get['login'] ?? false) {
            $data['login'] = $get['login'];
        }
        $html = $this->get('cgi/show_info.php', $data);
        Notification::addIfExists($html);

        return $this->indexPost(['option' => self::TYPE_EFFECTS13]);
    }

    public function indexPost(?array $post = null)
    {
        $opt = request()->post(self::OPTION);
        if (isset($post[self::OPTION])) {
            $opt = $post[self::OPTION];
        }
        $post = [
            $opt.'.x' => rand(1, 10),
            $opt.'.y' => rand(1, 10),
        ];
        $html = $this->post('cgi/change_info.php', [], $post);
        switch ($opt) {
            case self::TYPE_STUFF:
                $html .= $this->get('cgi/set_load.php', []);
                $html .= $this->get('cgi/scrolls_set_load.php', []);

                return view('info_stuff', $this->parser->getStuff($html));
            case self::TYPE_INFO:
                return view('info_info', $this->parser->getInfo($html));
            case self::TYPE_ARMY:
                return view('info_army', $this->parser->getArmy($html));
            case self::TYPE_DIARY:
                $html .= $this->get('cgi/e_show_letters.php', []);
                $html .= $this->get('cgi/pl_notebook.php', []);

                return view('info_diary', $this->parser->getDiary($html));
            case self::TYPE_EFFECTS:
                return view('info_effects', $this->parser->getEffects($html));
            case self::TYPE_RUNES:
                $money = $this->parser->getMoney($html);

                return view('info_runes', ['money' => $money]);
            case self::TYPE_RATINGS:
                return view('info_ratings', $this->parser->getRatings($html));
            case self::TYPE_EFFECTS13:
                return view('info_effects13', $this->parser->getEffects13($html));
            default:
                return $this->generic('cgi/change_info.php', [], $post);
        }
    }

    public function plusChar()
    {
        $opt = request()->post(self::OPTION);
        $post = [
            $opt.'.x' => rand(1, 10),
            $opt.'.y' => rand(1, 10),
        ];
        $this->post('cgi/plus_char.php', [], $post);

        return $this->indexPost([self::OPTION => self::TYPE_INFO]);
    }

    public function plusSkill()
    {
        $opt = request()->post(self::OPTION);
        $post = [
            $opt.'.x' => rand(1, 10),
            $opt.'.y' => rand(1, 10),
        ];
        $this->post('cgi/plus_skill.php', [], $post);

        return $this->indexPost([self::OPTION => self::TYPE_INFO]);
    }

    public function mailIncome()
    {
        $html = $this->get('cgi/msgs_read.php');

        return view('info_diary_mail', $this->parser->getMessage($html));
    }

    public function mailOutcome()
    {
        $html = $this->get('cgi/letters_read.php');

        return view('info_diary_mail', $this->parser->getMessage($html));
    }

    public function mail()
    {
        $data = request()->input();
        $html = $this->post('cgi/send_letter.php', $data);

        return view('mail', ['id' => 2956, 'name' => '', ...$this->parser->getMailForm($html), ...$data]);
    }

    public function deleteMessage()
    {
        $this->get('cgi/msgs_del.php');

        return $this->indexPost([self::OPTION => self::TYPE_DIARY]);
    }

    public function notePost()
    {
        $this->post('cgi/pl_notebook.php', []);

        return $this->indexPost([self::OPTION => self::TYPE_DIARY]);
    }

    public function armySelection()
    {
        $this->get('cgi/army_needcombat_ref.php');

        return view('empty', ['data' => '']);
    }

    public function unwear()
    {
        $this->get('cgi/inv_unwear.php');

        return $this->indexPost([self::OPTION => self::TYPE_STUFF]);
    }

    public function wear()
    {
        $html = $this->get('cgi/inv_wear.php');
        Notification::addIfExists($html);

        return $this->indexPost([self::OPTION => self::TYPE_STUFF]);
    }

    public function setWear()
    {
        $this->get('cgi/set_wear.php');

        return $this->indexPost([self::OPTION => self::TYPE_STUFF]);
    }

    public function setSave()
    {
        $this->get('cgi/set_save.php');

        return $this->indexPost([self::OPTION => self::TYPE_STUFF]);
    }

    public function scrollsSetSave()
    {
        $this->get('cgi/scrolls_set_save.php');

        return $this->indexPost([self::OPTION => self::TYPE_STUFF]);
    }

    public function scrollsSetWear()
    {
        $this->get('cgi/scrolls_set_wear.php');

        return $this->indexPost([self::OPTION => self::TYPE_STUFF]);
    }

    public function loadItems()
    {
        $html = $this->get('cgi/inv_load_items.php');
        $data = $this->parser->getStuffItems($html);

        $titles = [
            'd10' => 'Шлемы',
            'd11' => 'Амулеты',
            'd12' => 'Броня',
            'd13' => 'Оружие',
            'd14' => 'Щиты',
            'd15' => 'Кольца',
            'd16' => 'Перчатки',
            'd18' => 'Обувь',
            'd19' => 'Пояса',
            'd110' => 'Браслеты',
            'd113' => 'Боевые свитки',
            'd124' => 'Ключи',
            'd126' => 'Свитки',
            'd127' => 'Квестовые предметы',
        ];
        $data['title'] = $titles[request()->input('dv')] ?? '?';

        return view('info_stuff_items', $data);
    }

    public function addUmEffect()
    {
        $data = request()->post();
        $html = $this->get('cgi/add_um_effect.php', $data);
        Notification::addIfExists($html);
        Dialog::toast('Руна успешно куплена!');

        return $this->indexPost([self::OPTION => self::TYPE_RUNES]);
    }
}
