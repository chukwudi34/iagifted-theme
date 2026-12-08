/**
 * 2026 PAEO Results & Certificates
 * Vanilla JS: pill tabs + live certificate search.
 */
(function () {
	'use strict';

	function initTabs() {
		var tablist = document.querySelector('.paeo-tabs');
		if (!tablist) {
			return;
		}

		var tabs = Array.prototype.slice.call(tablist.querySelectorAll('.paeo-tab'));
		var panes = Array.prototype.slice.call(document.querySelectorAll('.paeo-pane'));

		function activate(tab) {
			var name = tab.getAttribute('data-tab');

			tabs.forEach(function (t) {
				var on = t === tab;
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.setAttribute('tabindex', on ? '0' : '-1');
			});

			panes.forEach(function (pane) {
				pane.hidden = pane.getAttribute('data-pane') !== name;
			});
		}

		tablist.addEventListener('click', function (event) {
			var tab = event.target.closest('.paeo-tab');
			if (tab) {
				event.preventDefault();
				activate(tab);
			}
		});

		tablist.addEventListener('keydown', function (event) {
			var tab = event.target.closest('.paeo-tab');
			if (!tab) {
				return;
			}
			var index = tabs.indexOf(tab);
			var next = null;

			if (event.key === 'ArrowRight') {
				next = tabs[(index + 1) % tabs.length];
			} else if (event.key === 'ArrowLeft') {
				next = tabs[(index - 1 + tabs.length) % tabs.length];
			} else if (event.key === 'Home') {
				next = tabs[0];
			} else if (event.key === 'End') {
				next = tabs[tabs.length - 1];
			}

			if (next) {
				event.preventDefault();
				activate(next);
				next.focus();
			}
		});

		// Deep links such as /paeo/#results already work; honour ?tab= if present.
		var params = new URLSearchParams(window.location.search);
		var requested = params.get('tab');
		if (requested) {
			var match = tabs.filter(function (t) {
				return t.getAttribute('data-tab') === requested;
			})[0];
			if (match) {
				activate(match);
			}
		}
	}

	function initSearch() {
		var input = document.getElementById('paeo-cert-search');
		var counter = document.getElementById('paeo-cert-count');
		var empty = document.getElementById('paeo-cert-empty');
		if (!input) {
			return;
		}

		var total = document.querySelectorAll('.paeo-cert-row').length;
		var groups = Array.prototype.slice.call(document.querySelectorAll('.paeo-cert-group'));

		function apply() {
			var query = input.value.trim().toLowerCase();
			var visibleTotal = 0;

			groups.forEach(function (group) {
				var rows = Array.prototype.slice.call(group.querySelectorAll('.paeo-cert-row'));
				var visible = 0;

				rows.forEach(function (row) {
					var haystack = (row.getAttribute('data-search') || '').toLowerCase();
					var show = query === '' || haystack.indexOf(query) !== -1;
					row.hidden = !show;
					if (show) {
						visible++;
					}
				});

				var countEl = group.querySelector('.paeo-group-count');
				if (countEl) {
					countEl.textContent = visible;
				}

				group.hidden = visible === 0;
				visibleTotal += visible;
			});

			if (counter) {
				counter.textContent = 'Showing ' + visibleTotal + ' of ' + total + ' certificates';
			}

			if (empty) {
				empty.classList.toggle('is-visible', visibleTotal === 0);
			}
		}

		input.addEventListener('input', apply);
		input.addEventListener('search', apply);
		apply();
	}

	function initAnchors() {
		var links = document.querySelectorAll('a[href="#results"]');
		Array.prototype.forEach.call(links, function (link) {
			link.addEventListener('click', function (event) {
				var target = document.getElementById('results');
				if (!target) {
					return;
				}
				event.preventDefault();
				target.scrollIntoView({
					behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
					block: 'start'
				});
				if (window.history && window.history.pushState) {
					window.history.pushState(null, '', '#results');
				}
			});
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initTabs();
			initSearch();
			initAnchors();
		});
	} else {
		initTabs();
		initSearch();
		initAnchors();
	}
})();
