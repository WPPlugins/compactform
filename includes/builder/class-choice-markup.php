<?php

namespace CompactForm\Builder;

defined( 'ABSPATH' ) || die();

class Choice_Markup {

	public const BOX_CLASS   = 'fcf7-check';
	public const INPUT_CLASS = 'fcf7-check-input';

	public static function inject( string $html ): string {
		if ( false === stripos( $html, 'wpcf7-list-item-label' ) ) {
			return $html;
		}

		$pattern = '#(<input\b[^>]*\btype=(["\'])(?:checkbox|radio)\2[^>]*>)(\s*<span\s+class="wpcf7-list-item-label")#i';

		$out = preg_replace_callback(
			$pattern,
			static function ( array $m ): string {
				if ( false !== strpos( $m[1], self::INPUT_CLASS ) ) {
					return $m[0];
				}

				return self::tag_with_class( $m[1] )
					. '<span class="' . self::BOX_CLASS . '" aria-hidden="true"><i class="ri-check-line"></i></span>'
					. $m[3];
			},
			$html
		);

		return null === $out ? $html : $out;
	}

	private static function tag_with_class( string $tag ): string {
		if ( preg_match( '#\sclass=(["\'])(.*?)\1#i', $tag, $m ) ) {
			return str_replace(
				$m[0],
				' class=' . $m[1] . trim( $m[2] . ' ' . self::INPUT_CLASS ) . $m[1],
				$tag
			);
		}

		return preg_replace(
			'#\s*/?>$#',
			' class="' . self::INPUT_CLASS . '"' . ( '/>' === substr( rtrim( $tag ), -2 ) ? ' />' : '>' ),
			$tag,
			1
		);
	}
}
