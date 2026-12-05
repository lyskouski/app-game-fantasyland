-- Copyright 2026 The terCAD team. All rights reserved.
-- Use of this content is governed by a CC BY-NC-ND 4.0 license that can be found in the LICENSE file.

-- Pandoc filter for EPUB: listings options (`label=...`, `caption=...`) are copied by pandoc as raw HTML attributes,
-- while `label` is not allowed in EPUB (XHTML) and fails the validation (RSC-005). The label is already used as `id`,
-- so it's dropped; the caption is shown as a paragraph below the code block (as "Listing" in the PDF version).
-- Listings languages of the PDF (`_lib/code-style.sty`) are unknown to the pandoc highlighter, and listings without
-- a language rely on the PDF default (`php8`), so most code blocks would stay plain text. They are mapped to the
-- closest pandoc languages; a block without a language is detected by the file named in its first line.
local LANGUAGES = { php8 = 'php', terminal = 'bash', html = 'html', yaml = 'yaml', java = 'java', php = 'php' }
local BY_FILE = {
  { '%.kt', 'kotlin' }, { '%.swift', 'swift' }, { '%.json', 'javascript' }, { '%.js', 'javascript' },
  { '%.env', 'bash' }, { '%.ya?ml', 'yaml' }, { '%.plist', 'xml' }, { '%.xml', 'xml' }, { '%.blade%.php', 'html' },
}

local function language(block)
  local current = block.classes[1]
  if current then
    return LANGUAGES[current] or current
  end
  local first = block.text:match('^[^\n]*') or ''
  for _, rule in ipairs(BY_FILE) do
    if first:find(rule[1]) then
      return rule[2]
    end
  end
  return 'php'
end

-- Pandoc highlights code as one `<span id="cb1-1"><a href="#cb1-1"></a>...</span>` per line, styled by classes in a
-- `<style>` element. Some readers break such markup at every coloured token, so the highlighted HTML is flattened: the
-- per-line wrappers and anchors are dropped, and the colours of the theme (`_lib/epub.theme`) are set inline.
local TOKENS = {
  Alert = 'al', Annotation = 'an', Attribute = 'at', BaseN = 'bn', BuiltIn = 'bu', ControlFlow = 'cf', Char = 'ch',
  Constant = 'cn', Comment = 'co', CommentVar = 'cv', Documentation = 'do', DataType = 'dt', DecVal = 'dv',
  Error = 'er', Extension = 'ex', Float = 'fl', Function = 'fu', Import = 'im', Information = 'in', Keyword = 'kw',
  Operator = 'op', Other = 'ot', Preprocessor = 'pp', SpecialChar = 'sc', SpecialString = 'ss', String = 'st',
  Variable = 'va', VerbatimString = 'vs', Warning = 'wa',
}

local function load_theme()
  local dir = PANDOC_SCRIPT_FILE:match('^(.*)[/\\]') or '.'
  local file = io.open(dir .. '/epub.theme', 'r')
  local theme = pandoc.json.decode(file:read('a'), false)
  file:close()
  local styles = {}
  for name, style in pairs(theme['text-styles']) do
    local css = {}
    if type(style['text-color']) == 'string' then table.insert(css, 'color:' .. style['text-color']) end
    if style['bold'] == true then table.insert(css, 'font-weight:bold') end
    if style['italic'] == true then table.insert(css, 'font-style:italic') end
    if style['underline'] == true then table.insert(css, 'text-decoration:underline') end
    if TOKENS[name] then styles[TOKENS[name]] = table.concat(css, ';') end
  end
  return theme, styles
end

local THEME, STYLES = load_theme()
local PRE = 'white-space:pre-wrap;overflow-wrap:anywhere;margin:1em 0;padding:0.5em;line-height:1.25;'
  .. 'font-family:monospace;font-size:85%;color:' .. THEME['text-color'] .. ';background-color:'
  .. THEME['background-color']

local function flatten(block)
  -- Only the highlighting is taken from the EPUB options: their template would render a standalone page per block
  local options = { highlight_style = PANDOC_WRITER_OPTIONS.highlight_style }
  local html = pandoc.write(pandoc.Pandoc({ block }), 'html5', options)
  local code = html:match('<code[^>]*>(.*)</code>')
  if not code then
    return nil
  end
  local lines = {}
  for line in (code .. '\n'):gmatch('(.-)\n') do
    line = line:gsub('^<span id="[^"]*"><a [^>]*></a>(.*)</span>$', '%1')
    line = line:gsub('<span class="(%a%a)">', function(class)
      local css = STYLES[class]
      return (css and css ~= '') and ('<span style="' .. css .. '">') or '<span>'
    end)
    line = line:gsub('<span>([^<]*)</span>', '%1')
    table.insert(lines, line)
  end
  local id = block.identifier ~= '' and (' id="' .. block.identifier .. '"') or ''
  return pandoc.RawBlock('html', '<pre' .. id .. ' style="' .. PRE .. '"><code>' .. table.concat(lines, '\n')
    .. '</code></pre>')
end

function CodeBlock(block)
  block.classes = { language(block) }
  local caption = block.attributes['caption']
  block.attributes = {}
  local result = flatten(block) or block
  if caption then
    return { result, pandoc.Para({ pandoc.Emph(pandoc.Str(caption)) }) }
  end
  return result
end

-- Inline code (`\q{...}`) comes as `<span style="color: purple"><code>...</code></span>`, and some readers don't show
-- a code element nested into a coloured span. The colour is moved to the code element itself.
function Span(span)
  local style = span.attributes['style']
  if style and style:match('^color:') and #span.content == 1 and span.content[1].t == 'Code' then
    local code = span.content[1]
    code.attributes['style'] = style
    return code
  end
  return span
end

-- EPUB is split into several files (one per section), and pandoc rewrites cross-file links only for anchors it tracks
-- (headers and divs), not for figures: `\cref{img:...}` to a figure of another section points to a missing fragment
-- (RSC-012). Moving the identifier to a wrapping div makes such links resolvable.
function Figure(figure)
  local id = figure.identifier
  if id == nil or id == '' then
    return figure
  end
  figure.identifier = ''
  return pandoc.Div({ figure }, pandoc.Attr(id))
end
