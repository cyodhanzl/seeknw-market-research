(function () {
	'use strict';

	function init(root) {
		var form = root.querySelector('.seeknw-mr-form');
		if (!form) return;

		var steps = Array.prototype.slice.call(root.querySelectorAll('.seeknw-mr-step'));
		var total = steps.length;
		var current = 0;
		var bar = root.querySelector('.seeknw-mr-progress-bar');
		var numEl = root.querySelector('.seeknw-mr-step-num');
		var btnBack = root.querySelector('.seeknw-mr-back');
		var btnNext = root.querySelector('.seeknw-mr-next');
		var btnSubmit = root.querySelector('.seeknw-mr-submit');
		var errEl = root.querySelector('.seeknw-mr-nav-error');

		function show(i) {
			current = Math.max(0, Math.min(i, total - 1));
			steps.forEach(function (s, idx) {
				var on = idx === current;
				s.hidden = !on;
				s.classList.toggle('is-active', on);
			});
			var pct = ((current + 1) / total) * 100;
			if (bar) bar.style.width = pct + '%';
			if (numEl) numEl.textContent = String(current + 1);

			var last = current === total - 1;
			if (btnBack) btnBack.hidden = current === 0;
			if (btnNext) btnNext.hidden = last;
			if (btnSubmit) btnSubmit.hidden = !last;
			hideErr();

			var active = steps[current];
			var focusable = active.querySelector('input:not([type=hidden]), textarea, select');
			if (focusable) {
				setTimeout(function () { focusable.focus(); }, 50);
			}
		}

		function hideErr() {
			if (!errEl) return;
			errEl.hidden = true;
			errEl.textContent = '';
		}

		function showErr(msg) {
			if (!errEl) return;
			errEl.hidden = false;
			errEl.textContent = msg;
		}

		function stepValid() {
			var step = steps[current];
			if (!step) return true;
			var required = step.getAttribute('data-required') === '1';
			var type = step.getAttribute('data-type') || '';

			if (type === 'contact') {
				var name = form.querySelector('[name=contact_name]');
				var biz = form.querySelector('[name=contact_business]');
				var email = form.querySelector('[name=contact_email]');
				if (!name || !name.value.trim()) { showErr('Please enter your name.'); return false; }
				if (!biz || !biz.value.trim()) { showErr('Please enter your business name.'); return false; }
				if (!email || !email.value.trim()) { showErr('Please enter your email.'); return false; }
				if (email && email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
					showErr('Please enter a valid email.');
					return false;
				}
				return true;
			}

			if (type === 'consent') {
				var c = form.querySelector('[name=consent]');
				if (!c || !c.checked) {
					showErr('Please accept the privacy consent to continue.');
					return false;
				}
				return true;
			}

			if (!required) return true;

			var radios = step.querySelectorAll('input[type=radio]');
			if (radios.length) {
				var checked = step.querySelector('input[type=radio]:checked');
				if (!checked) { showErr('Please select an option.'); return false; }
				return true;
			}

			var checks = step.querySelectorAll('input[type=checkbox]');
			if (checks.length) {
				var any = step.querySelector('input[type=checkbox]:checked');
				if (!any) { showErr('Please select at least one option.'); return false; }
				return true;
			}

			var input = step.querySelector('input[type=text], input[type=email], input[type=number], input[type=tel], textarea, select');
			if (input) {
				if (!String(input.value || '').trim()) {
					showErr('Please answer this question.');
					return false;
				}
			}
			return true;
		}

		if (btnNext) {
			btnNext.addEventListener('click', function () {
				if (!stepValid()) return;
				show(current + 1);
			});
		}
		if (btnBack) {
			btnBack.addEventListener('click', function () {
				show(current - 1);
			});
		}

		root.addEventListener('change', function (e) {
			var t = e.target;
			if (!t || t.type !== 'radio') return;
			var step = t.closest('.seeknw-mr-step');
			if (!step || !step.classList.contains('is-active')) return;
			var type = step.getAttribute('data-type');
			if (type === 'single_choice' || type === 'yes_no' || type === 'rating') {
				setTimeout(function () {
					if (current < total - 1 && stepValid()) show(current + 1);
				}, 220);
			}
		});

		form.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' && e.target && e.target.tagName !== 'TEXTAREA') {
				e.preventDefault();
				if (current === total - 1) {
					if (stepValid()) form.requestSubmit ? form.requestSubmit() : form.submit();
				} else if (stepValid()) {
					show(current + 1);
				}
			}
		});

		form.addEventListener('submit', function (e) {
			if (!stepValid()) {
				e.preventDefault();
			}
		});

		show(0);
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('.seeknw-mr-typeform').forEach(init);
	});
})();
