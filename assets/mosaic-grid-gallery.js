/**
 * Mosaic Grid Gallery v1.2.0 — bento-gallery.js
 * Lightbox vanilla JS : navigation, clavier, swipe mobile, fermeture backdrop
 */

(function () {
    'use strict';

    /* ------------------------------------------------------------------ */
    /*  État de la lightbox                                                  */
    /* ------------------------------------------------------------------ */
    var state = {
        active: null,   // élément .mosaic-grid-lightbox courant
        items: [],      // liste des .mosaic-grid-lb-trigger du groupe actif
        index: 0,       // index courant dans items
        loading: false
    };

    /* ------------------------------------------------------------------ */
    /*  Helpers                                                              */
    /* ------------------------------------------------------------------ */

    function getLightbox(group) {
        return document.getElementById(group + '-lb');
    }

    function getGroupItems(group) {
        return Array.from(
            document.querySelectorAll(
                '.mosaic-grid-lb-trigger[data-lb-group="' + group + '"]'
            )
        );
    }

    function showLightbox(lb) {
        lb.classList.remove('nk-lb-hidden');
        document.body.style.overflow = 'hidden';
        state.active = lb;
        // Focus sur le bouton fermer pour l'accessibilité
        var closeBtn = lb.querySelector('.nk-lb-close');
        if (closeBtn) {
            setTimeout(function () { closeBtn.focus(); }, 60);
        }
    }

    function hideLightbox(lb) {
        if (!lb) return;
        lb.classList.add('nk-lb-hidden');
        document.body.style.overflow = '';
        state.active = null;
        state.items  = [];
        state.index  = 0;
    }

    function applyImage(img, src, title, caption, spinner, cb) {
        if (spinner) spinner.classList.remove('nk-lb-spinning');
        img.src = src;
        img.alt = title || '';
        img.style.opacity = '1';
        if (caption) caption.textContent = title || '';
        state.loading = false;
        if (typeof cb === 'function') cb();
    }

    function loadImage(lb, src, title, onLoaded) {
        var img     = lb.querySelector('.nk-lb-img');
        var caption = lb.querySelector('.nk-lb-caption');
        var spinner = lb.querySelector('.nk-lb-spinner');

        img.style.opacity = '0';
        img.style.transition = 'opacity 0.22s ease';
        if (spinner) spinner.classList.add('nk-lb-spinning');

        var tempImg = new Image();
        tempImg.onload  = function () { applyImage(img, src, title, caption, spinner, onLoaded); };
        tempImg.onerror = function () { applyImage(img, src, title, caption, spinner); };
        tempImg.src = src;
        state.loading = true;
    }

    function updateNav(lb) {
        var prev = lb.querySelector('.nk-lb-prev');
        var next = lb.querySelector('.nk-lb-next');
        if (!prev || !next) return;

        if (state.items.length <= 1) {
            prev.classList.add('nk-lb-hidden');
            next.classList.add('nk-lb-hidden');
        } else {
            prev.classList.toggle('nk-lb-hidden', state.index === 0);
            next.classList.toggle('nk-lb-hidden', state.index === state.items.length - 1);
        }
    }

    function openItem(lb, items, index) {
        var item  = items[index];
        var src   = item.dataset.lbSrc   || '';
        var title = item.dataset.lbTitle || '';

        state.items = items;
        state.index = index;

        loadImage(lb, src, title, function () {
            updateNav(lb);
        });
        updateNav(lb);
    }

    function navigate(delta) {
        var lb = state.active;
        if (!lb || state.loading) return;

        var newIndex = state.index + delta;
        if (newIndex < 0 || newIndex >= state.items.length) return;

        openItem(lb, state.items, newIndex);
    }

    /* ------------------------------------------------------------------ */
    /*  Ouverture — clic sur une cellule trigger                            */
    /* ------------------------------------------------------------------ */

    document.addEventListener('click', function (e) {
        // Navigation lightbox
        if (e.target.closest('.nk-lb-prev')) { navigate(-1); return; }
        if (e.target.closest('.nk-lb-next')) { navigate(1);  return; }
        if (e.target.closest('.nk-lb-close'))           { hideLightbox(state.active); return; }
        if (e.target.classList.contains('nk-lb-backdrop')) { hideLightbox(state.active); return; }

        // Ouverture lightbox depuis la grille
        var trigger = e.target.closest('.mosaic-grid-lb-trigger');
        if (!trigger) return;
        e.preventDefault();
        var group = trigger.dataset.lbGroup;
        if (!group) return;
        var lb = getLightbox(group);
        if (!lb) return;
        var items = getGroupItems(group);
        var index = items.indexOf(trigger);
        if (index === -1) index = 0;
        showLightbox(lb);
        openItem(lb, items, index);
    });

    /* ------------------------------------------------------------------ */
    /*  Clavier                                                              */
    /* ------------------------------------------------------------------ */

    document.addEventListener('keydown', function (e) {
        if (!state.active) return;

        switch (e.key) {
            case 'Escape':
                hideLightbox(state.active);
                break;
            case 'ArrowLeft':
                navigate(-1);
                break;
            case 'ArrowRight':
                navigate(1);
                break;
        }
    });

    /* ------------------------------------------------------------------ */
    /*  Swipe mobile (touch)                                                 */
    /* ------------------------------------------------------------------ */

    var touchStartX = 0;
    var touchStartY = 0;

    document.addEventListener('touchstart', function (e) {
        if (!state.active) return;
        touchStartX = e.changedTouches[0].clientX;
        touchStartY = e.changedTouches[0].clientY;
    }, { passive: true });

    document.addEventListener('touchend', function (e) {
        if (!state.active) return;

        var dx = e.changedTouches[0].clientX - touchStartX;
        var dy = e.changedTouches[0].clientY - touchStartY;

        // Swipe horizontal significatif (> 50px) et plus horizontal que vertical
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
            navigate(dx < 0 ? 1 : -1);
        }
    }, { passive: true });

    /* ------------------------------------------------------------------ */
    /*  Compacité automatique — comblement des cases vides (1.5.15)          */
    /* ------------------------------------------------------------------ */
    // `grid-auto-flow: dense` ne fait que REPLACER une cellule suivante dans
    // un trou où elle tient : il ne change jamais sa taille. Les étendues des
    // cellules étant fixes (taille × orientation), un trou qu'aucune cellule
    // restante n'épouse restait vide (démo mesurée : 8 cases vides sur 6
    // colonnes, 2 sur 4 colonnes).
    // Ici, après le placement du navigateur, on lit la grille RÉELLE et on
    // agrandit une cellule voisine sur chaque case vide (d'abord en largeur,
    // puis en hauteur). Si des cases restent vides (cellules imbriquées en
    // « moulinet »), on reprend le tassement case par case en ajustant la
    // cellule qui ne tient pas, et on garde le meilleur des deux résultats.
    // Les positions obtenues sont figées. Rien sur mobile (une seule colonne),
    // rien si « Compacité automatique » est à Non.

    function bentoPistes(valeur) {
        return String(valeur || '').split(' ').map(parseFloat).filter(function (v) { return !isNaN(v); });
    }

    function bentoPlusProche(liste, v) {
        var k = 0, ecart = Infinity;
        for (var i = 0; i < liste.length; i++) {
            var d = Math.abs(liste[i] - v);
            if (d < ecart) { ecart = d; k = i; }
        }
        return k;
    }

    // Carte d'occupation : occ[rangée][colonne] = indice de la boîte, -1 si vide.
    function bentoCarte(boites, C) {
        var R = 0, occ = [], i, j, k;
        for (k = 0; k < boites.length; k++) R = Math.max(R, boites[k].r1 + 1);
        for (i = 0; i < R; i++) { occ.push([]); for (j = 0; j < C; j++) occ[i].push(-1); }
        for (k = 0; k < boites.length; k++) {
            var b = boites[k];
            if (b.c0 < 0 || b.c1 >= C || b.c1 < b.c0 || b.r1 < b.r0) return null;
            for (i = b.r0; i <= b.r1; i++) for (j = b.c0; j <= b.c1; j++) {
                if (occ[i][j] !== -1) return null; // chevauchement : lecture incohérente
                occ[i][j] = k;
            }
        }
        return occ;
    }

    // Agrandit des voisins sur les cases vides tant que c'est possible. Rend le nombre de cases restées vides.
    function bentoEtendre(boites, occ, C) {
        var R = occ.length, i, j, n;
        function libre(r0, r1, c0, c1) {
            if (r0 < 0 || c0 < 0 || r1 >= R || c1 >= C) return false;
            for (var a = r0; a <= r1; a++) for (var z = c0; z <= c1; z++) if (occ[a][z] !== -1) return false;
            return true;
        }
        function prendre(k, r0, r1, c0, c1) {
            for (var a = r0; a <= r1; a++) for (var z = c0; z <= c1; z++) occ[a][z] = k;
        }
        function etendre(k, i, j) {
            var b = boites[k];
            if (b.c1 === j - 1 && i >= b.r0 && i <= b.r1 && libre(b.r0, b.r1, j, j)) { prendre(k, b.r0, b.r1, j, j); b.c1 = j; return true; }
            if (b.c0 === j + 1 && i >= b.r0 && i <= b.r1 && libre(b.r0, b.r1, j, j)) { prendre(k, b.r0, b.r1, j, j); b.c0 = j; return true; }
            if (b.r1 === i - 1 && j >= b.c0 && j <= b.c1 && libre(i, i, b.c0, b.c1)) { prendre(k, i, i, b.c0, b.c1); b.r1 = i; return true; }
            if (b.r0 === i + 1 && j >= b.c0 && j <= b.c1 && libre(i, i, b.c0, b.c1)) { prendre(k, i, i, b.c0, b.c1); b.r0 = i; return true; }
            return false;
        }
        var encore = true, tours = 0;
        while (encore && tours++ < R * C + 1) {
            encore = false;
            for (i = 0; i < R && !encore; i++) {
                for (j = 0; j < C && !encore; j++) {
                    if (occ[i][j] !== -1) continue;
                    var voisins = [
                        j > 0 ? occ[i][j - 1] : -1, j < C - 1 ? occ[i][j + 1] : -1,
                        i > 0 ? occ[i - 1][j] : -1, i < R - 1 ? occ[i + 1][j] : -1
                    ];
                    for (n = 0; n < 4 && !encore; n++) {
                        if (voisins[n] !== -1 && etendre(voisins[n], i, j)) encore = true;
                    }
                }
            }
        }
        var reste = 0;
        for (i = 0; i < R; i++) for (j = 0; j < C; j++) if (occ[i][j] === -1) reste++;
        return reste;
    }

    // Tassement case par case : chaque première case libre reçoit la première cellule
    // (dans l'ordre) qui y tient. Si aucune ne tient : avec `grandir`, la voisine de
    // gauche (ou du dessus) s'agrandit sur la place libre ; sinon, ou si c'est
    // impossible, la cellule suivante est ajustée à la place libre.
    function bentoTasser(tailles, C, grandir) {
        var occ = [], boites = [], reste = tailles.map(function (t, k) { return k; });
        var i = 0, j = 0;
        function rangee(r) { while (occ.length <= r) { var l = []; for (var z = 0; z < C; z++) l.push(-1); occ.push(l); } }
        function libre(r0, h, c0, w) {
            rangee(r0 + h - 1);
            for (var a = r0; a < r0 + h; a++) for (var z = c0; z < c0 + w; z++) if (z >= C || occ[a][z] !== -1) return false;
            return true;
        }
        while (reste.length) {
            rangee(i);
            while (occ[i][j] !== -1) { j++; if (j >= C) { j = 0; i++; rangee(i); } }
            var run = 0;
            while (j + run < C && occ[i][j + run] === -1) run++;
            var choix = -1, w, h, n;
            for (n = 0; n < reste.length; n++) {
                var t = tailles[reste[n]];
                if (t.w <= run && libre(i, t.h, j, t.w)) { choix = n; w = t.w; h = t.h; break; }
            }
            if (choix === -1 && grandir) {
                var g = j > 0 ? boites[occ[i][j - 1]] : null, kg = j > 0 ? occ[i][j - 1] : -1;
                if (g && g.r0 === i && g.c1 === j - 1 && libre(g.r0, g.r1 - g.r0 + 1, j, run)) {
                    for (var a1 = g.r0; a1 <= g.r1; a1++) for (var z1 = j; z1 < j + run; z1++) occ[a1][z1] = kg;
                    g.c1 = j + run - 1;
                    continue;
                }
                var kh = i > 0 ? occ[i - 1][j] : -1, hb = kh !== -1 ? boites[kh] : null;
                if (hb && hb.r1 === i - 1 && hb.c0 >= j && hb.c1 <= j + run - 1) {
                    for (var z2 = hb.c0; z2 <= hb.c1; z2++) occ[i][z2] = kh;
                    hb.r1 = i;
                    continue;
                }
            }
            if (choix === -1) {
                choix = 0;
                w = Math.min(tailles[reste[0]].w, run);
                h = 1;
                while (h < tailles[reste[0]].h && libre(i, h + 1, j, w)) h++;
            }
            var k = reste.splice(choix, 1)[0];
            boites[k] = { r0: i, r1: i + h - 1, c0: j, c1: j + w - 1 };
            rangee(i + h - 1);
            for (var a = i; a < i + h; a++) for (var z = j; z < j + w; z++) occ[a][z] = k;
        }
        return boites;
    }

    function bentoCombler(grille) {
        var cellules = [], n;
        for (n = 0; n < grille.children.length; n++) {
            var c = grille.children[n];
            if (!c.classList.contains('mosaic-grid-cell')) continue;
            // Repartir du placement d'origine (style posé par le serveur).
            if (c.hasAttribute('data-mosaic-grid-style')) {
                c.setAttribute('style', c.getAttribute('data-mosaic-grid-style'));
            } else {
                c.setAttribute('data-mosaic-grid-style', c.getAttribute('style') || '');
            }
            cellules.push(c);
        }
        grille.setAttribute('data-mosaic-grid-gaps', '0');

        var cs = getComputedStyle(grille);
        var lc = bentoPistes(cs.gridTemplateColumns);
        var lr = bentoPistes(cs.gridTemplateRows);
        if (lc.length < 2 || !lr.length || !cellules.length) return;

        var gx = parseFloat(cs.columnGap) || 0, gy = parseFloat(cs.rowGap) || 0;
        function bornes(l, g) {
            var d = [], f = [], x = 0;
            l.forEach(function (t) { d.push(x); f.push(x + t); x += t + g; });
            return { d: d, f: f };
        }
        var bc = bornes(lc, gx), br = bornes(lr, gy);
        var rg = grille.getBoundingClientRect();
        var ox = rg.left + (parseFloat(cs.borderLeftWidth) || 0) + (parseFloat(cs.paddingLeft) || 0);
        var oy = rg.top + (parseFloat(cs.borderTopWidth) || 0) + (parseFloat(cs.paddingTop) || 0);
        var C = lc.length;

        // 1. Placement du navigateur, lu sur la page.
        var els = [], lues = [];
        for (n = 0; n < cellules.length; n++) {
            var r = cellules[n].getBoundingClientRect();
            if (!r.width || !r.height) continue; // cellule masquée
            els.push(cellules[n]);
            lues.push({
                c0: bentoPlusProche(bc.d, r.left - ox), c1: bentoPlusProche(bc.f, r.right - ox),
                r0: bentoPlusProche(br.d, r.top - oy),  r1: bentoPlusProche(br.f, r.bottom - oy)
            });
        }
        if (!els.length) return;
        var copie = function (l) { return l.map(function (b) { return { r0: b.r0, r1: b.r1, c0: b.c0, c1: b.c1 }; }); };
        var a = copie(lues), occA = bentoCarte(a, C);
        if (!occA) return; // lecture incohérente : on ne touche à rien
        var trous = 0, i, j;
        for (i = 0; i < occA.length; i++) for (j = 0; j < C; j++) if (occA[i][j] === -1) trous++;
        if (!trous) return; // déjà plein : le placement du navigateur reste tel quel
        var tailles = lues.map(function (b) { return { w: b.c1 - b.c0 + 1, h: b.r1 - b.r0 + 1 }; });
        // Écart avec les tailles voulues (une cellule réduite compte double).
        function ecart(l) {
            var e = 0;
            l.forEach(function (b, k) {
                var dw = (b.c1 - b.c0 + 1) - tailles[k].w, dh = (b.r1 - b.r0 + 1) - tailles[k].h;
                e += (dw < 0 ? -2 * dw : dw) + (dh < 0 ? -2 * dh : dh);
            });
            return e;
        }
        var meilleur = a, reste = bentoEtendre(a, occA, C), note = ecart(a);

        // 2. Repli si des cases restent vides : tassement case par case (en agrandissant
        //    une voisine, puis en ajustant la cellule suivante), suivi du même agrandissement.
        [true, false].forEach(function (grandir) {
            if (!reste) return;
            var t = bentoTasser(tailles, C, grandir), occT = bentoCarte(t, C);
            if (!occT) return;
            var r = bentoEtendre(t, occT, C), e = ecart(t);
            if (r < reste || (r === reste && e < note)) { meilleur = t; reste = r; note = e; }
        });
        grille.setAttribute('data-mosaic-grid-gaps', String(reste));

        // Positions figées : chaque cellule reçoit sa place exacte.
        meilleur.forEach(function (b, k) {
            els[k].style.setProperty('grid-column', (b.c0 + 1) + ' / span ' + (b.c1 - b.c0 + 1), 'important');
            els[k].style.setProperty('grid-row', (b.r0 + 1) + ' / span ' + (b.r1 - b.r0 + 1), 'important');
        });
    }

    function bentoComblerTout(racine) {
        var grilles = (racine || document).querySelectorAll('.mosaic-grid-wrapper[data-mosaic-grid-dense="1"] > .mosaic-grid-grid');
        for (var g = 0; g < grilles.length; g++) {
            try { bentoCombler(grilles[g]); } catch (e) { /* jamais bloquer la page pour une mise en forme */ }
        }
    }

    // Au chargement, puis à chaque changement de LARGEUR (les points d'arrêt
    // changent les colonnes ; une barre d'adresse mobile ne change que la hauteur).
    var bentoLargeur = window.innerWidth, bentoMinuteur = null;
    bentoComblerTout();
    document.addEventListener('DOMContentLoaded', function () { bentoComblerTout(); });
    window.addEventListener('load', function () { bentoComblerTout(); });
    window.addEventListener('resize', function () {
        if (window.innerWidth === bentoLargeur) return;
        bentoLargeur = window.innerWidth;
        clearTimeout(bentoMinuteur);
        bentoMinuteur = setTimeout(function () { bentoComblerTout(); }, 100);
    });
    if (window.ResizeObserver) {
        // Grille rendue visible plus tard (onglet, accordéon) : sa largeur passe de 0 à N.
        var bentoObs = new ResizeObserver(function (entrees) {
            entrees.forEach(function (e) {
                var w = Math.round(e.contentRect.width);
                if (e.target._mosaicGridWidth === w) return; // hauteur seule : c'est notre propre placement
                e.target._mosaicGridWidth = w;
                window.requestAnimationFrame(function () {
                    try { bentoCombler(e.target); } catch (x) { /* idem */ }
                });
            });
        });
        var bentoSuivre = function () {
            var gs = document.querySelectorAll('.mosaic-grid-wrapper[data-mosaic-grid-dense="1"] > .mosaic-grid-grid');
            for (var g = 0; g < gs.length; g++) {
                if (!gs[g]._mosaicGridWatched) { gs[g]._mosaicGridWatched = true; bentoObs.observe(gs[g]); }
            }
        };
        bentoSuivre();
        document.addEventListener('DOMContentLoaded', bentoSuivre);
    }
    // Éditeur Elementor : la grille est re-rendue à chaque réglage.
    function bentoElementor() {
        if (!window.elementorFrontend || !window.elementorFrontend.hooks) return false;
        window.elementorFrontend.hooks.addAction('frontend/element_ready/mosaic-grid-gallery.default', function ($scope) {
            var el = $scope && $scope[0] ? $scope[0] : null;
            if (el) setTimeout(function () { bentoComblerTout(el); }, 0);
        });
        return true;
    }
    if (!bentoElementor() && window.jQuery) {
        window.jQuery(window).on('elementor/frontend/init', bentoElementor);
    }

})();
