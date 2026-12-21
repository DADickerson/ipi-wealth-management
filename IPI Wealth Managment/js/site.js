/* IPI Wealth Management - small site helpers (no jQuery needed) */
(function () {
	'use strict';
	function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }

	ready(function () {
		// Current year in the footer
		document.querySelectorAll('[data-current-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

		// Scrolling text band: copy the items once so the loop is seamless.
		// Edit the words in the HTML <ul class="scrolling-text">; this copies them automatically.
		document.querySelectorAll('.scrolling-text').forEach(function (ul) {
			Array.prototype.slice.call(ul.children).forEach(function (li) {
				var c = li.cloneNode(true); c.setAttribute('aria-hidden', 'true'); ul.appendChild(c);
			});
		});

		// Solutions overview pills: highlight the section currently on screen
		var pills = document.querySelectorAll('.pill-nav-button');
		if (pills.length && 'IntersectionObserver' in window) {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (!e.isIntersecting) return;
					pills.forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('href') === '#' + e.target.id); });
				});
			}, { rootMargin: '-45% 0px -50% 0px' });
			pills.forEach(function (p) { var t = document.querySelector(p.getAttribute('href')); if (t) io.observe(t); });
		}
	});
})();

/* News & Insights page: category filter + page numbers.
   Works on <ul class="js-news" data-per-page="6"> - every <li data-cat="..."> is one article.
   Page buttons are built automatically, so adding articles adds pages. */
(function () {
	'use strict';
	document.addEventListener('DOMContentLoaded', function () {
		var list = document.querySelector('.js-news');
		if (!list) return;
		var items = Array.prototype.slice.call(list.children);
		var per = parseInt(list.getAttribute('data-per-page'), 10) || 6;
		var pager = document.querySelector('.news-pages');
		var count = document.querySelector('.news-count');
		var filters = document.querySelectorAll('[data-news-filter]');
		var top = document.getElementById('articles');
		var cat = 'all', page = 1;

		function matching() { return items.filter(function (li) { return cat === 'all' || li.getAttribute('data-cat') === cat; }); }

		function button(label, target, opts) {
			var li = document.createElement('li'), a = document.createElement('a');
			a.href = '#articles'; a.innerHTML = label;
			if (opts.aria) a.setAttribute('aria-label', opts.aria);
			if (opts.current) { li.className = 'uk-active'; a.setAttribute('aria-current', 'page'); }
			if (opts.disabled) { li.className = 'uk-disabled'; a.setAttribute('aria-disabled', 'true'); a.tabIndex = -1; }
			a.addEventListener('click', function (e) { e.preventDefault(); if (opts.disabled || opts.current) return; page = target; render(true); });
			li.appendChild(a); return li;
		}

		function render(scroll) {
			var m = matching(), pages = Math.max(1, Math.ceil(m.length / per));
			if (page > pages) page = pages;
			var start = (page - 1) * per, shown = m.slice(start, start + per);
			items.forEach(function (li) { li.hidden = shown.indexOf(li) === -1; });
			if (window.UIkit) UIkit.update(list);

			if (count) count.textContent = m.length ? 'Showing ' + (start + 1) + '–' + (start + shown.length) + ' of ' + m.length + ' articles' : 'No articles in this category yet.';
			if (pager) {
				pager.innerHTML = '';
				pager.hidden = pages < 2;
				pager.appendChild(button('<span uk-pagination-previous></span>', page - 1, { aria: 'Previous page', disabled: page === 1 }));
				for (var i = 1; i <= pages; i++) pager.appendChild(button(String(i), i, { aria: 'Page ' + i, current: i === page }));
				pager.appendChild(button('<span uk-pagination-next></span>', page + 1, { aria: 'Next page', disabled: page === pages }));
			}
			if (scroll && top) top.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}

		filters.forEach(function (a) {
			a.addEventListener('click', function (e) {
				e.preventDefault();
				cat = a.getAttribute('data-news-filter'); page = 1;
				filters.forEach(function (b) { b.parentNode.classList.toggle('uk-active', b === a); });
				render(false);
			});
		});
		render(false);
	});
})();

/* Let's Connect page (connect.html)
   - "Find an Advisor" buttons link to connect.html?topic=advisor, which preselects the topic.
   - Checks the required fields and shows a thank-you note. While the form still has
     data-demo (no email service connected yet) nothing is actually sent. */
(function () {
	'use strict';
	document.addEventListener('DOMContentLoaded', function () {
		var form = document.querySelector('.connect-form');
		if (!form) return;
		var topic = (location.search.match(/[?&]topic=([^&]+)/) || [])[1];
		var sel = form.querySelector('[name="topic"]');
		if (topic && sel && sel.querySelector('option[value="' + topic + '"]')) sel.value = topic;

		form.addEventListener('submit', function (e) {
			var bad = [];
			form.querySelectorAll('[required]').forEach(function (el) {
				var ok = el.value.trim() !== '' && (el.type !== 'email' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value.trim()));
				el.classList.toggle('uk-form-danger', !ok);
				el.setAttribute('aria-invalid', ok ? 'false' : 'true');
				if (!ok) bad.push(el);
			});
			var status = form.querySelector('.cf-status');
			if (bad.length) {
				e.preventDefault();
				status.hidden = false; status.className = 'cf-status is-error';
				status.textContent = 'Please fill in the highlighted fields.';
				bad[0].focus();
				return;
			}
			if (form.hasAttribute('data-demo')) {
				e.preventDefault();
				status.hidden = false; status.className = 'cf-status is-ok';
				status.textContent = 'Thank you! A member of our team will be in touch soon. (Demo: this form is not connected yet - call (217) 425-6340.)';
				form.querySelectorAll('input:not([type=radio]), textarea, select').forEach(function (el) { el.value = ''; el.classList.remove('uk-form-danger'); });
			}
		});
		form.querySelectorAll('[required]').forEach(function (el) {
			el.addEventListener('input', function () { if (el.value.trim()) { el.classList.remove('uk-form-danger'); el.setAttribute('aria-invalid', 'false'); } });
		});
	});
})();
