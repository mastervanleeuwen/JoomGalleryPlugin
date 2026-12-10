<?php
/**
 * Configuration for php-cs-fixer, based on the one of JoomGallery
 * (https://github.com/JoomGalleryfriends/JoomGallery/blob/master/.php-cs-fixer.dist.php).
 *
 * Dry run:   ./vendor/bin/php-cs-fixer fix --dry-run --diff
 * Fix:       ./vendor/bin/php-cs-fixer fix
 */

$finder = PhpCsFixer\Finder::create()
  ->in([__DIR__ . '/services', __DIR__ . '/src'])
  ->name('*.php')
  ->ignoreDotFiles(true)
  ->ignoreVCS(true);

return (new PhpCsFixer\Config())
  ->setParallelConfig(PhpCsFixer\Runner\Parallel\ParallelConfigFactory::detect())
  ->setRiskyAllowed(true)
  ->setHideProgress(false)
  ->setUsingCache(false)
  ->setIndent('  ')
  ->setLineEnding("\n")
  ->setRules([
    '@PSR1' => true,
    'encoding' => true,
    'indentation_type' => true,
    'line_ending' => true,
    'blank_line_after_opening_tag' => false,

    // Arrays & commas
    'array_syntax' => ['syntax' => 'short'],
    'trim_array_spaces' => true,
    'no_whitespace_before_comma_in_array' => true,
    'no_trailing_comma_in_singleline' => true,
    'trailing_comma_in_multiline' => ['elements' => ['arrays']],
    'array_indentation' => true,

    // Operators, spacing & braces
    'binary_operator_spaces' => false,
    'blank_line_before_statement' => ['statements' => ['return', 'if', 'for', 'foreach', 'while']],
    'no_break_comment' => ['comment_text' => "'break' intentionally omitted"],
    'braces_position' => false,
    'control_structure_continuation_position' => ['position' => 'next_line'],
    'type_declaration_spaces' => ['elements' => ['function', 'property']],
    'method_argument_space' => ['on_multiline' => 'ignore'],

    // Imports
    'ordered_imports' => ['imports_order' => ['class', 'function', 'const'], 'sort_algorithm' => 'alpha'],

    // Misc quality/cleanup
    'no_useless_else' => true,
    'native_function_invocation' => ['include' => ['@compiler_optimized']],
    'nullable_type_declaration_for_default_null_value' => true,
    'no_unneeded_control_parentheses' => true,
    'combine_consecutive_issets' => true,
    'combine_consecutive_unsets' => true,
    'no_useless_sprintf' => true,
    'lowercase_keywords' => true,
    'logical_operators' => true,

    // Whitespace hygiene
    'single_quote' => true,
    'no_trailing_whitespace' => true,
    'no_whitespace_in_blank_line' => true,
    'no_spaces_after_function_name' => true,
    'phpdoc_indent' => true,
    'phpdoc_trim' => true,
  ])
  ->setFinder($finder);
