(function ($) {
	'use strict';

	function refreshEditor(editorId) {
		if (!editorId) return;

		// TinyMCE (Visual)
		if (window.tinymce && typeof window.tinymce.execCommand === 'function') {
			try {
				window.tinymce.execCommand('mceRemoveEditor', true, editorId);
				window.tinymce.execCommand('mceAddEditor', true, editorId);
			} catch (e) {
				// noop
			}
		}

		// Quicktags (Text)
		if (window.quicktags && window.QTags && !window.QTags.instances[editorId]) {
			var textarea = document.getElementById(editorId);
			if (textarea) {
				try {
					window.quicktags({ id: editorId });
				} catch (e2) {
					// noop
				}
			}
		}
	}

	function refreshEditorsInPanel() {
		var panel = document.getElementById('mwm_product_tabs_panel');
		if (!panel) return;

		var textareas = panel.querySelectorAll('textarea[id^="mwm_product_tab_"]');
		if (!textareas || !textareas.length) return;

		textareas.forEach(function (ta) {
			refreshEditor(ta.id);
		});
	}

	function scheduleRefresh() {
		// WooCommerce shows panels after click; wait a tick.
		window.setTimeout(refreshEditorsInPanel, 80);
	}

	$(function () {
		// Click on WooCommerce product data tab "Pestañas" (our custom tab key: mwm_product_tabs).
		$(document).on('click', 'li.mwm_product_tabs_tab a, a[href="#mwm_product_tabs_panel"]', scheduleRefresh);

		// If the panel is already active on load (rare), refresh once.
		if ($('#mwm_product_tabs_panel').is(':visible')) {
			scheduleRefresh();
		}
	});
})(jQuery);

