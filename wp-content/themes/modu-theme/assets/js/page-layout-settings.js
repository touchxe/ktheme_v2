( function ( wp ) {
	'use strict';

	if ( ! wp || ! wp.plugins || ! wp.editPost || ! wp.components || ! wp.data || ! wp.element ) {
		return;
	}

	var registerPlugin = wp.plugins.registerPlugin;
	var PluginDocumentSettingPanel = wp.editPost.PluginDocumentSettingPanel;
	var ToggleControl = wp.components.ToggleControl;
	var useSelect = wp.data.useSelect;
	var useDispatch = wp.data.useDispatch;
	var createElement = wp.element.createElement;

	function ModuPageLayoutSettings() {
		var isFullWidth = useSelect( function ( select ) {
			var meta = select( 'core/editor' ).getEditedPostAttribute( 'meta' );

			return Boolean( meta && meta._modu_full_width );
		}, [] );
		var editPost = useDispatch( 'core/editor' ).editPost;

		return createElement(
			PluginDocumentSettingPanel,
			{
				name: 'modu-page-layout-settings',
				title: '페이지 레이아웃',
			},
			createElement( ToggleControl, {
				label: '전체 너비로 표시',
				help: isFullWidth
					? '페이지 콘텐츠를 브라우저 너비에 맞춰 표시합니다.'
					: '기본 콘텐츠 너비인 1240px로 표시합니다.',
				checked: isFullWidth,
				onChange: function ( value ) {
					editPost( {
						meta: {
							_modu_full_width: value,
						},
					} );
				},
			} )
		);
	}

	registerPlugin( 'modu-page-layout-settings', {
		render: ModuPageLayoutSettings,
	} );
}( window.wp ) );
