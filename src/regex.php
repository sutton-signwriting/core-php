<?php
namespace Sgnw\Core\Regex;

/**
 * Convert a regex with capturing groups into a non-capturing equivalent.
 *
 * @param string $pattern
 * @return string
 */
function non_capturing($pattern)
{
    return preg_replace('/\((?!\?)/', '(?:', $pattern);
}

// ----------------------------
// FSW patterns
// ----------------------------

/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_null(); // "S00000"
 */
function fsw_pattern_null() { return 'S00000'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_symbol(); // "S[123][0-9a-f]{2}[0-5][0-9a-f]"
 */
function fsw_pattern_symbol() { return 'S[123][0-9a-f]{2}[0-5][0-9a-f]'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_number(); // "[0-9]{3}"
 */
function fsw_pattern_number() { return '[0-9]{3}'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_sort(); // "A"
 */
function fsw_pattern_sort() { return 'A'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_box(); // "[BLMR]"
 */
function fsw_pattern_box() { return '[BLMR]'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_null_or_symbol(); // "(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])"
 */
function fsw_pattern_null_or_symbol()
{
    return '(?:' . fsw_pattern_null() . '|' . fsw_pattern_symbol() . ')';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_prefix(); // "(?:A(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])+)"
 */
function fsw_pattern_prefix()
{
    return '(?:' . fsw_pattern_sort() . fsw_pattern_null_or_symbol() . '+)';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_coord(); // "[0-9]{3}x[0-9]{3}"
 */
function fsw_pattern_coord()
{
    return fsw_pattern_number() . 'x' . fsw_pattern_number();
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_spatial(); // "S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3}"
 */
function fsw_pattern_spatial()
{
    return fsw_pattern_symbol() . fsw_pattern_coord();
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_signbox(); // "[BLMR][0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*"
 */
function fsw_pattern_signbox()
{
    return fsw_pattern_box() . fsw_pattern_coord() . '(?:' . fsw_pattern_spatial() . ')*';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_sign(); // "(?:A(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])+)?[BLMR][0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*"
 */
function fsw_pattern_sign()
{
    return fsw_pattern_prefix() . '?' . fsw_pattern_signbox();
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fsw_pattern_sortable(); // "(?:A(?:S00000|S[123][0-9a-f]{2}[0-5][0-9a-f])+)[BLMR][0-9]{3}x[0-9]{3}(?:S[123][0-9a-f]{2}[0-5][0-9a-f][0-9]{3}x[0-9]{3})*"
 */
function fsw_pattern_sortable()
{
    return fsw_pattern_prefix() . fsw_pattern_signbox();
}

// ----------------------------
// FSW Query patterns
// ----------------------------

/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_null(); // "S00000"
 */
function fswquery_pattern_null() { return fsw_pattern_null(); }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_base(); // "[123][0-9a-f]{2}"
 */
function fswquery_pattern_base() { return '[123][0-9a-f]{2}'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_coord(); // "(?:[0-9]{3}x[0-9]{3})?"
 */
function fswquery_pattern_coord() { return '(?:' . fsw_pattern_coord() . ')?'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_var(); // "V[0-9]+"
 */
function fswquery_pattern_var() { return 'V[0-9]+'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_symbol(); // "S[123][0-9a-f]{2}[0-5u][0-9a-fu]"
 */
function fswquery_pattern_symbol()
{
    return 'S' . fswquery_pattern_base() . '[0-5u][0-9a-fu]';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_null_or_symbol(); // "(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu])"
 */
function fswquery_pattern_null_or_symbol()
{
    return '(?:' . fswquery_pattern_null() . '|' . fswquery_pattern_symbol() . ')';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_range(); // "R[123][0-9a-f]{2}t[123][0-9a-f]{2}"
 */
function fswquery_pattern_range()
{
    return 'R' . fswquery_pattern_base() . 't' . fswquery_pattern_base();
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_item(); // "(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2})"
 */
function fswquery_pattern_item()
{
    return '(?:' . fswquery_pattern_null() . '|' . fswquery_pattern_symbol() . '|' . fswquery_pattern_range() . ')';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_list(); // "(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2})(?:o(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2}))*"
 */
function fswquery_pattern_list()
{
    return fswquery_pattern_item() . '(?:o' . fswquery_pattern_item() . ')*';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_prefix(); // "(?:A(?:(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2})(?:o(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2}))*)+)?T"
 */
function fswquery_pattern_prefix()
{
    return '(?:A(?:' . fswquery_pattern_list() . ')+)?T';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_signbox(); // "(?:(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2})(?:o(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2}))*(?:[0-9]{3}x[0-9]{3})?)*"
 */
function fswquery_pattern_signbox()
{
    return '(?:' . fswquery_pattern_list() . fswquery_pattern_coord() . ')*';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\fswquery_pattern_full(); // "Q((?:A(?:(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2})(?:o(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2}))*)+)?T)?((?:(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2})(?:o(?:S00000|S[123][0-9a-f]{2}[0-5u][0-9a-fu]|R[123][0-9a-f]{2}t[123][0-9a-f]{2}))*(?:[0-9]{3}x[0-9]{3})?)*)?(V[0-9]+)?(-?)"
 */
function fswquery_pattern_full()
{
    return 'Q(' . fswquery_pattern_prefix() . ')?(' . fswquery_pattern_signbox() . ')?(' . fswquery_pattern_var() . ')?(-?)';
}

// ----------------------------
// Style patterns
// ----------------------------

/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_colorize(); // "C"
 */
function style_pattern_colorize() { return 'C'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_colorhex(); // "(?:[0-9a-fA-F]{3}){1,2}"
 */
function style_pattern_colorhex() { return '(?:[0-9a-fA-F]{3}){1,2}'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_colorname(); // "[a-zA-Z]+"
 */
function style_pattern_colorname() { return '[a-zA-Z]+'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_padding(); // "P[0-9]{2}"
 */
function style_pattern_padding() { return 'P[0-9]{2}'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_zoom(); // "Z(?:[0-9]+(?:\.[0-9]+)?|x)"
 */
function style_pattern_zoom() { return 'Z(?:[0-9]+(?:\\.[0-9]+)?|x)'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_classbase(); // "-?[_a-zA-Z][_a-zA-Z0-9-]{0,100}"
 */
function style_pattern_classbase() { return '-?[_a-zA-Z][_a-zA-Z0-9-]{0,100}'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_id(); // "[a-zA-Z][_a-zA-Z0-9-]{0,100}"
 */
function style_pattern_id() { return '[a-zA-Z][_a-zA-Z0-9-]{0,100}'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_colorbase(); // "(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)"
 */
function style_pattern_colorbase()
{
    return '(?:' . style_pattern_colorhex() . '|' . style_pattern_colorname() . ')';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_color(); // "_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)_"
 */
function style_pattern_color()
{
    return '_' . style_pattern_colorbase() . '_';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_colors(); // "_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_"
 */
function style_pattern_colors()
{
    return '_' . style_pattern_colorbase() . '(?:,' . style_pattern_colorbase() . ')?_';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_background(); // "G_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)_"
 */
function style_pattern_background()
{
    return 'G' . style_pattern_color();
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_detail(); // "D_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_"
 */
function style_pattern_detail()
{
    return 'D' . style_pattern_colors();
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_detailsym(); // "D[0-9]{2}_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_"
 */
function style_pattern_detailsym()
{
    return 'D[0-9]{2}' . style_pattern_colors();
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_classes(); // "-?[_a-zA-Z][_a-zA-Z0-9-]{0,100}(?: -?[_a-zA-Z][_a-zA-Z0-9-]{0,100})*"
 */
function style_pattern_classes()
{
    return style_pattern_classbase() . '(?: ' . style_pattern_classbase() . ')*';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_full_groups(); // "-(C)?(P[0-9]{2})?(G_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)_)?(D_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_)?(Z(?:[0-9]+(?:\.[0-9]+)?|x))?(?:-((?:D[0-9]{2}_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_)*))?(?:-(-?[_a-zA-Z][_a-zA-Z0-9-]{0,100}(?: -?[_a-zA-Z][_a-zA-Z0-9-]{0,100})*)?!(?:([a-zA-Z][_a-zA-Z0-9-]{0,100})!)?)?"
 */
function style_pattern_full_groups()
{
    return '-(' . style_pattern_colorize() . ')?(' . style_pattern_padding() . ')?(' . style_pattern_background() . ')?'
        . '(' . style_pattern_detail() . ')?(' . style_pattern_zoom() . ')?'
        . '(?:-((?:' . style_pattern_detailsym() . ')*))?'
        . '(?:-(' . style_pattern_classes() . ')?!(?:(' . style_pattern_id() . ')!)?)?';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\style_pattern_full(); // "-(?:C)?(?:P[0-9]{2})?(?:G_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)_)?(?:D_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_)?(?:Z(?:[0-9]+(?:\.[0-9]+)?|x))?(?:-(?:(?:D[0-9]{2}_(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+)(?:,(?:(?:[0-9a-fA-F]{3}){1,2}|[a-zA-Z]+))?_)*))?(?:-(?:-?[_a-zA-Z][_a-zA-Z0-9-]{0,100}(?: -?[_a-zA-Z][_a-zA-Z0-9-]{0,100})*)?!(?:(?:[a-zA-Z][_a-zA-Z0-9-]{0,100})!)?)?"
 */
function style_pattern_full()
{
    return non_capturing(style_pattern_full_groups());
}

// ----------------------------
// SWU patterns (used by convert)
// ----------------------------

/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_null(); // "\x{40000}"
 */
function swu_pattern_null() { return "\\x{40000}"; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_symbol(); // "(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])"
 */
function swu_pattern_symbol() { return '(?:[\\x{40001}-\\x{40FFF}]|[\\x{41000}-\\x{4FCFF}]|[\\x{4FD00}-\\x{4FD80}])'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_number(); // "[\x{1D80C}-\x{1D9FF}]"
 */
function swu_pattern_number() { return '[\\x{1D80C}-\\x{1D9FF}]'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_sort(); // "\x{1D800}"
 */
function swu_pattern_sort() { return "\\x{1D800}"; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_box(); // "[\x{1D801}-\x{1D804}]"
 */
function swu_pattern_box() { return "[\\x{1D801}-\\x{1D804}]"; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_null_or_symbol(); // "(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}]))"
 */
function swu_pattern_null_or_symbol()
{
    return '(?:' . swu_pattern_null() . '|' . swu_pattern_symbol() . ')';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_prefix(); // "(?:\x{1D800}(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}]))+)"
 */
function swu_pattern_prefix()
{
    return '(?:' . swu_pattern_sort() . swu_pattern_null_or_symbol() . '+)';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_coord(); // "(?:[\x{1D80C}-\x{1D9FF}]){2}"
 */
function swu_pattern_coord()
{
    return '(?:' . swu_pattern_number() . '){2}';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_spatial(); // "(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{1D80C}-\x{1D9FF}]){2}"
 */
function swu_pattern_spatial()
{
    return swu_pattern_symbol() . swu_pattern_coord();
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_signbox(); // "[\x{1D801}-\x{1D804}](?:[\x{1D80C}-\x{1D9FF}]){2}(?:(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{1D80C}-\x{1D9FF}]){2})*"
 */
function swu_pattern_signbox()
{
    return swu_pattern_box() . swu_pattern_coord() . '(?:' . swu_pattern_spatial() . ')*';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_sign(); // "(?:\x{1D800}(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}]))+)?[\x{1D801}-\x{1D804}](?:[\x{1D80C}-\x{1D9FF}]){2}(?:(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{1D80C}-\x{1D9FF}]){2})*"
 */
function swu_pattern_sign()
{
    return swu_pattern_prefix() . '?' . swu_pattern_signbox();
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swu_pattern_sortable(); // "(?:\x{1D800}(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}]))+)[\x{1D801}-\x{1D804}](?:[\x{1D80C}-\x{1D9FF}]){2}(?:(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{1D80C}-\x{1D9FF}]){2})*"
 */
function swu_pattern_sortable()
{
    return swu_pattern_prefix() . swu_pattern_signbox();
}

// ----------------------------
// SWU Query patterns
// ----------------------------

/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_null(); // "\x{40000}"
 */
function swuquery_pattern_null() { return swu_pattern_null(); }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_base(); // "(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])"
 */
function swuquery_pattern_base() { return swu_pattern_symbol(); }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_coord(); // "(?:[\x{1D80C}-\x{1D9FF}]{2})?"
 */
function swuquery_pattern_coord() { return '(?:' . swu_pattern_number() . '{2})?'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_var(); // "V[0-9]+"
 */
function swuquery_pattern_var() { return 'V[0-9]+'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_symbol(); // "(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?"
 */
function swuquery_pattern_symbol() { return swuquery_pattern_base() . 'f?r?'; }
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_null_or_symbol(); // "(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?)"
 */
function swuquery_pattern_null_or_symbol()
{
    return '(?:' . swuquery_pattern_null() . '|' . swuquery_pattern_symbol() . ')';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_range(); // "R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])"
 */
function swuquery_pattern_range()
{
    return 'R' . swuquery_pattern_base() . swuquery_pattern_base();
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_item(); // "(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}]))"
 */
function swuquery_pattern_item()
{
    return '(?:' . swuquery_pattern_null() . '|' . swuquery_pattern_symbol() . '|' . swuquery_pattern_range() . ')';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_list(); // "(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}]))(?:o(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])))*"
 */
function swuquery_pattern_list()
{
    return swuquery_pattern_item() . '(?:o' . swuquery_pattern_item() . ')*';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_prefix(); // "(?:A(?:(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}]))(?:o(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])))*)+)?T"
 */
function swuquery_pattern_prefix()
{
    return '(?:A(?:' . swuquery_pattern_list() . ')+)?T';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_signbox(); // "(?:(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}]))(?:o(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])))*(?:[\x{1D80C}-\x{1D9FF}]{2})?)*"
 */
function swuquery_pattern_signbox()
{
    return '(?:' . swuquery_pattern_list() . swuquery_pattern_coord() . ')*';
}
/**
 * @return string
 * @example
 * \Sgnw\Core\Regex\swuquery_pattern_full(); // "Q((?:A(?:(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}]))(?:o(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])))*)+)?T)?((?:(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}]))(?:o(?:\x{40000}|(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])f?r?|R(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])(?:[\x{40001}-\x{40FFF}]|[\x{41000}-\x{4FCFF}]|[\x{4FD00}-\x{4FD80}])))*(?:[\x{1D80C}-\x{1D9FF}]{2})?)*)?(V[0-9]+)?(-?)"
 */
function swuquery_pattern_full()
{
    return 'Q(' . swuquery_pattern_prefix() . ')?(' . swuquery_pattern_signbox() . ')?(' . swuquery_pattern_var() . ')?(-?)';
}
