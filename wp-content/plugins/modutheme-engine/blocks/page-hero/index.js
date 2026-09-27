(function (wp) {
	const h = wp.element.createElement;
	const { __ } = wp.i18n;
	const { useBlockProps, InspectorControls, MediaUpload, MediaUploadCheck } = wp.blockEditor;
	const { PanelBody, TextControl, SelectControl, ToggleControl, ColorPalette, Button, Disabled } = wp.components;
	const ServerSideRender = wp.serverSideRender.default || wp.serverSideRender;
	const styles = [
		['clean', 'Clean'],
		['image', 'Image Background'],
		['kenburns', 'Ken Burns'],
		['split', 'Split Right Visual'],
		['video', 'Video Background'],
	].map(([value, label]) => ({ value, label }));

	wp.blocks.registerBlockType('modutheme-engine/page-hero', {
		edit: ({ attributes, setAttributes }) => {
			const field = (Component, key, label, extra = {}) => h(Component, {
				label: __(label, 'modutheme-engine'),
				value: attributes[key],
				onChange: (value) => setAttributes({ [key]: value }),
				...extra,
			});
			const colors = [
				['accentColor', '강조 색상'],
				['textColor', '글자 색상'],
				['overlayColor', '오버레이 색상'],
			].map(([key, label]) => h('div', { key },
				h('p', null, __(label, 'modutheme-engine')),
				h(ColorPalette, {
					value: attributes[key],
					onChange: (value) => setAttributes({ [key]: value || '' }),
					disabled: attributes.useThemeSettings,
				})
			));

			return h(wp.element.Fragment, null,
				h(InspectorControls, null,
					h(PanelBody, { title: __('페이지 히어로 설정', 'modutheme-engine') },
					h('p', { className: 'components-base-control__help' }, __('페이지 제목과 요약은 현재 페이지에서, 위치와 관련 페이지는 대표 메뉴에서 자동으로 가져옵니다.', 'modutheme-engine')),
					h(ToggleControl, {
						label: __('테마 전역 설정 사용', 'modutheme-engine'),
						checked: attributes.useThemeSettings,
						onChange: (useThemeSettings) => setAttributes({ useThemeSettings }),
					}),
					h(ToggleControl, {
						label: __('히어로 표시', 'modutheme-engine'),
						checked: attributes.enabled,
						onChange: (enabled) => setAttributes({ enabled }),
						disabled: attributes.useThemeSettings,
					}),
					field(SelectControl, 'style', '표현 방식', {
						options: styles,
						disabled: attributes.useThemeSettings,
					}),
					h(MediaUploadCheck, null,
						h(MediaUpload, {
							allowedTypes: ['image'],
							multiple: false,
							onSelect: (media) => setAttributes({ imageUrl: media.url }),
							render: ({ open }) => h(Button, {
								variant: 'secondary',
								onClick: open,
								disabled: attributes.useThemeSettings,
							}, __('미디어에서 이미지 선택', 'modutheme-engine')),
						})
					),
					field(TextControl, 'imageUrl', '이미지 URL', { disabled: attributes.useThemeSettings }),
					field(TextControl, 'youtubeUrl', 'YouTube URL', { disabled: attributes.useThemeSettings }),
					...colors
				)
			),
				h('div', useBlockProps(),
				h(Disabled, null,
					h(ServerSideRender, {
						block: 'modutheme-engine/page-hero',
						attributes,
					})
				)
			)
			);
		},
		save: () => null,
	});
})(window.wp);
