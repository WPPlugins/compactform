<?php
/**
 * "Input" section (Style tab) for checkbox / radio / acceptance.
 *
 * Everything here paints `.fcf7-check`, the replica box Choice_Markup puts beside each native
 * control — the control itself takes almost no CSS, which is why the replica exists. Keys that
 * predate the replica (`input_size`, `input_gap`, `input_accent`) keep their names and meaning,
 * so forms styled before it carry over.
 */

namespace CompactForm\Builder\Abstracts\Traits;

use CompactForm\Builder\Controls_Manager;

defined( 'ABSPATH' ) || die();

trait Check_Style_Control {

	protected function register_check_style_controls( string $section_id = 'choice_input', string $label = '' ): void {
		$box     = '{{WRAPPER}} .fcf7-check';
		$checked = '{{WRAPPER}} .fcf7-check-input:checked + .fcf7-check';
		$hover   = '{{WRAPPER}} .wpcf7-list-item label:hover .fcf7-check';
		$text    = '{{WRAPPER}} .wpcf7-list-item .wpcf7-list-item-label';

		$this->start_section(
			$section_id,
			[
				'label' => '' !== $label ? $label : __( 'Input', 'compactform' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
			$this->add_control(
				'input_size',
				[
					'type'       => Controls_Manager::SLIDER,
					'label'      => __( 'Size', 'compactform' ),
					'units'      => [ 'px', 'em', 'rem', 'custom' ],
					'min'        => 0,
					'max'        => 60,
					'responsive' => true,
					'selectors'  => [ $box => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ],
				]
			);
			$this->add_control(
				'input_gap',
				[
					'type'       => Controls_Manager::SLIDER,
					'label'      => __( 'Gap', 'compactform' ),
					'units'      => [ 'px', 'em', 'rem', 'custom' ],
					'min'        => 0,
					'max'        => 50,
					'responsive' => true,
					'selectors'  => [ $text => 'margin-inline-start: {{SIZE}}{{UNIT}};' ],
				]
			);
			$this->add_control(
				'input_margin',
				[
					'type'       => Controls_Manager::DIMENSIONS,
					'label'      => __( 'Margin', 'compactform' ),
					'responsive' => true,
					'selectors'  => [
						$box => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);			$this->add_control(
				'input_radius',
				[
					'type'       => Controls_Manager::DIMENSIONS,
					'label'      => __( 'Border Radius', 'compactform' ),
					'responsive' => true,
					'selectors'  => [
						$box => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);
			// The mark is an icon glyph, so its size is the box's font-size — it does not follow
			// Size on its own, which is why this control exists beside it.
			$this->add_control(
				'input_mark_size',
				[
					'type'       => Controls_Manager::SLIDER,
					'label'      => __( 'Mark Size', 'compactform' ),
					'units'      => [ 'px', 'em', 'rem', 'custom' ],
					'min'        => 0,
					'max'        => 60,
					'responsive' => true,
					'selectors'  => [ $box => 'font-size: {{SIZE}}{{UNIT}};' ],
				]
			);
			$this->add_control(
				'input_transition',
				[
					'type'      => Controls_Manager::SLIDER,
					'label'     => __( 'Transition Duration', 'compactform' ),
					'units'     => [ 's' ],
					'min'       => 0,
					'max'       => 3,
					'step'      => 0.1,
					'selectors' => [ $box => 'transition: all {{SIZE}}{{UNIT}} ease;' ],
				]
			);

			$this->start_controls_tabs( 'check_style_tabs', [ 'separator' => 'before' ] );

				$this->start_controls_tab(
					'check_tab_normal',
					[
						'label' => __( 'Normal', 'compactform' ),
					]
				);
					$this->add_control(
						'input_bg',
						[
							'type'      => Controls_Manager::COLOR,
							'label'     => __( 'Background Color', 'compactform' ),
							'selectors' => [ $box => 'background-color: {{VALUE}};' ],
						]
					);
					$this->add_control(
						'input_border',
						[
							'type'     => Controls_Manager::BORDER,
							'label'    => __( 'Border', 'compactform' ),
							'selector' => $box,
						]
					);
					$this->add_control(
						'input_shadow',
						[
							'type'     => Controls_Manager::BOX_SHADOW,
							'label'    => __( 'Box Shadow', 'compactform' ),
							'selector' => $box,
						]
					);
				$this->end_controls_tab();

				$this->start_controls_tab(
					'check_tab_checked',
					[
						'label' => __( 'Checked', 'compactform' ),
					]
				);
					// Was `accent-color` on the native control; on the replica the same value
					// reads as the filled box, which is what it produced before.
					$this->add_control(
						'input_accent',
						[
							'type'      => Controls_Manager::COLOR,
							'label'     => __( 'Background Color', 'compactform' ),
							'selectors' => [ $checked => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ],
						]
					);
					$this->add_control(
						'input_mark_color',
						[
							'type'      => Controls_Manager::COLOR,
							'label'     => __( 'Mark Color', 'compactform' ),
							'selectors' => [ $checked => 'color: {{VALUE}};' ],
						]
					);
					$this->add_control(
						'input_border_checked',
						[
							'type'      => Controls_Manager::COLOR,
							'label'     => __( 'Border Color', 'compactform' ),
							'selectors' => [ $checked => 'border-color: {{VALUE}} !important;' ],
						]
					);
					$this->add_control(
						'input_shadow_checked',
						[
							'type'     => Controls_Manager::BOX_SHADOW,
							'label'    => __( 'Box Shadow', 'compactform' ),
							'selector' => $checked,
						]
					);
				$this->end_controls_tab();

				$this->start_controls_tab(
					'check_tab_hover',
					[
						'label' => __( 'Hover', 'compactform' ),
					]
				);
					$this->add_control(
						'input_bg_hover',
						[
							'type'      => Controls_Manager::COLOR,
							'label'     => __( 'Background Color', 'compactform' ),
							'selectors' => [ $hover => 'background-color: {{VALUE}};' ],
						]
					);
					$this->add_control(
						'input_border_hover',
						[
							'type'      => Controls_Manager::COLOR,
							'label'     => __( 'Border Color', 'compactform' ),
							'selectors' => [ $hover => 'border-color: {{VALUE}} !important;' ],
						]
					);
					$this->add_control(
						'input_shadow_hover',
						[
							'type'     => Controls_Manager::BOX_SHADOW,
							'label'    => __( 'Box Shadow', 'compactform' ),
							'selector' => $hover,
						]
					);
				$this->end_controls_tab();

			$this->end_controls_tabs();
		$this->end_section();
	}
}
