(function () {
	var d = document.documentElement, b = document.body, $ = function (id) { return document.getElementById(id); };
	function ler(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
	function gravar(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }

	var tema = $('tema');
	function rotulo() { tema.textContent = d.getAttribute('data-t') === 'escuro' ? 'Claro' : 'Escuro'; }
	rotulo();
	tema.onclick = function () {
		var t = d.getAttribute('data-t') === 'escuro' ? 'claro' : 'escuro';
		d.setAttribute('data-t', t); gravar('jt-tema', t); rotulo();
	};

	var sz = 18;
	$('fonte').onclick = function () { sz = sz >= 22 ? 18 : sz + 2; d.style.fontSize = sz + 'px'; };
	$('menu').onclick = function () { this.setAttribute('aria-expanded', $('nav').classList.toggle('on')); };

	var botao = $('ler');
	if (!botao) { return; }
	var fundos = ['branco', 'sepia', 'escuro'], lt = 1.3;
	function pintar(f) {
		fundos.forEach(function (x) { b.classList.toggle(x, x === f); });
		document.querySelectorAll('[data-f]').forEach(function (x) { x.setAttribute('aria-pressed', x.getAttribute('data-f') === f); });
	}
	function leitura(ligar) {
		b.classList.toggle('leitura', ligar);
		if (ligar) {
			var f = ler('jt-fundo');
			pintar(fundos.indexOf(f) > -1 ? f : (d.getAttribute('data-t') === 'escuro' ? 'escuro' : 'branco'));
		} else {
			fundos.forEach(function (x) { b.classList.remove(x); });
		}
		window.scrollTo(0, 0);
	}
	function tamanho(x) {
		lt = Math.min(1.9, Math.max(1.1, lt + x));
		b.style.setProperty('--lt', lt + 'rem');
	}
	botao.onclick = function () { leitura(true); };
	$('sair').onclick = function () { leitura(false); };
	$('menos').onclick = function () { tamanho(-0.15); };
	$('mais').onclick = function () { tamanho(0.15); };
	document.querySelectorAll('[data-f]').forEach(function (x) {
		x.onclick = function () { var f = x.getAttribute('data-f'); pintar(f); gravar('jt-fundo', f); };
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && b.classList.contains('leitura')) { leitura(false); }
	});
}());
