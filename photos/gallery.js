// ============================================================
//  Gallery — prototype overlay (remplacer par Muuri en v2)
// ============================================================

// ---- CONFIGURATION — à modifier avant de tester -----------

// ⚠ Remplace par ton Cloudinary cloud name
//   (Cloudinary Console › Settings › Account › Cloud name)
const CLOUD_NAME = 'dz3vcq1om';

// ⚠ Ajoute / retire des entrées ici pour étendre les catégories.
//   Chaque valeur doit correspondre exactement à un tag Cloudinary.
const CATEGORIES = ['moto', 'montagne'];

// Labels lisibles affichés dans la sidebar (ajoute une entrée par catégorie)
const CATEGORY_LABELS = {
    moto:     'Moto',
    montagne: 'Montagne',
};

// Icônes emoji affichées dans la sidebar (ajoute une entrée par catégorie)
const CATEGORY_ICONS = {
    __all__:  '🖼',
    moto:     '🏍',
    montagne: '⛰',
};

const THUMB_TRANSFORM = 'w_600,c_limit,q_auto,f_auto';
const FULL_TRANSFORM  = 'w_1600,c_limit,q_auto,f_auto';

// -----------------------------------------------------------


function buildUrl(publicId, transform) {
    return `https://res.cloudinary.com/${CLOUD_NAME}/image/upload/${transform}/${publicId}`;
}

// Passe par cloudinary_list.php (proxy PHP → Admin API) pour obtenir toutes les images,
// y compris celles sans tag. Chaque ressource inclut son tableau de tags.
async function fetchAllPhotos() {
    const res = await fetch('cloudinary_list.php');
    if (!res.ok) throw new Error(`Proxy error: HTTP ${res.status}`);
    const data = await res.json();
    if (data.error) throw new Error(data.error);

    return (data.resources || []).map(r => ({
        ...r,
        // Ne garde que les tags reconnus comme catégories ; [] = sans catégorie
        categories: (r.tags || []).filter(t => CATEGORIES.includes(t)),
    }));
}

// Fisher-Yates in-place
function shuffle(arr) {
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
}


// ----- Rendu de la grille ----------------------------------

let allPhotos = []; // mélangé une seule fois, jamais re-mélangé

function renderGallery(photos) {
    const grid = document.getElementById('gallery-grid');
    grid.innerHTML = '';
    for (const photo of photos) {
        const item = document.createElement('div');
        item.className = 'gallery-item';
        // Catégories en data-attribute, séparées par des espaces pour le filtrage
        item.dataset.category = photo.categories.join(' ');

        const img = document.createElement('img');
        img.src = buildUrl(photo.public_id, THUMB_TRANSFORM);
        img.alt = photo.categories.map(c => CATEGORY_LABELS[c] || c).join(', ');
        img.loading = 'lazy';

        item.appendChild(img);
        item.addEventListener('click', () => openOverlay(photo));
        grid.appendChild(item);
    }
}

// ----- Filtrage --------------------------------------------

function filterPhotos(cat) {
    const items = document.querySelectorAll('.gallery-item');
    items.forEach(item => {
        const cats = item.dataset.category.split(' ');
        const visible = cat === '__all__' || cats.includes(cat);
        item.classList.toggle('hidden', !visible);
    });

    // Met à jour l'état actif dans la sidebar
    document.querySelectorAll('.gallery-filter').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.filter === cat);
    });
}


// ----- Sidebar ---------------------------------------------

function buildSidebarFilters() {
    const sidebar = document.getElementById('sidebar');

    // "Toutes" + une entrée par catégorie
    // ⚠ Pour ajouter une catégorie, ajouter son tag dans CATEGORIES ci-dessus
    const entries = [
        { key: '__all__', label: 'Toutes' },
        ...CATEGORIES.map(c => ({ key: c, label: CATEGORY_LABELS[c] || c })),
    ];

    for (const { key, label } of entries) {
        const btn = document.createElement('button');
        btn.className = 'gallery-filter' + (key === '__all__' ? ' active' : '');
        btn.dataset.filter = key;
        btn.title = label; // tooltip utile quand la sidebar est réduite

        const icon = document.createElement('span');
        icon.className = 'gallery-filter-icon';
        icon.textContent = CATEGORY_ICONS[key] || '📷';
        icon.setAttribute('aria-hidden', 'true');

        const text = document.createElement('span');
        text.textContent = label;

        btn.appendChild(icon);
        btn.appendChild(text);
        btn.addEventListener('click', () => filterPhotos(key));
        sidebar.appendChild(btn);
    }
}


// ----- Helpers EXIF ----------------------------------------

function formatShutter(val) {
    if (!val) return null;
    const n = parseFloat(val);
    if (isNaN(n)) return null;
    if (n >= 1) return `${n}s`;
    return `1/${Math.round(1 / n)}s`;
}

function formatFocal(val) {
    if (!val) return null;
    const m = String(val).match(/([\d.]+)/);
    if (!m) return null;
    return `${Math.round(parseFloat(m[1]))} mm`;
}

function formatDate(val) {
    if (!val) return null;
    const normalized = val.replace(/^(\d{4}):(\d{2}):(\d{2})/, '$1-$2-$3');
    const d = new Date(normalized);
    if (isNaN(d)) return null;
    return d.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
}

// ----- Panneau d'infos -------------------------------------

function buildInfoPanel(photo) {
    const meta  = photo.image_metadata || {};
    const panel = document.getElementById('overlay-info');
    panel.innerHTML = '';

    // Catégories
    const catDiv = document.createElement('div');
    catDiv.className = 'info-categories';
    const catNames = photo.categories.map(c => CATEGORY_LABELS[c] || c);
    (catNames.length ? catNames : ['Sans catégorie']).forEach(name => {
        const tag = document.createElement('span');
        tag.className = 'info-tag';
        tag.textContent = name;
        catDiv.appendChild(tag);
    });
    panel.appendChild(catDiv);

    // Appareil + objectif
    const camera = [meta.Make, meta.Model].filter(Boolean).join(' ');
    if (camera || meta.LensModel) {
        const sec = document.createElement('div');
        sec.className = 'info-section';
        if (camera) {
            const el = document.createElement('div');
            el.className = 'info-camera';
            el.textContent = camera;
            sec.appendChild(el);
        }
        if (meta.LensModel) {
            const el = document.createElement('div');
            el.className = 'info-lens';
            el.textContent = meta.LensModel;
            sec.appendChild(el);
        }
        panel.appendChild(sec);
    }

    // Grille exposition (seulement les valeurs présentes)
    const cells = [
        { v: meta.FNumber      ? `f/${parseFloat(meta.FNumber)}` : null, l: 'Ouverture' },
        { v: formatShutter(meta.ExposureTime),                            l: 'Vitesse'   },
        { v: meta.ISOSpeedRatings ? String(meta.ISOSpeedRatings) : null,  l: 'ISO'       },
        { v: formatFocal(meta.FocalLength),                               l: 'Focale'    },
    ].filter(c => c.v);

    if (cells.length) {
        const grid = document.createElement('div');
        grid.className = 'info-grid';
        cells.forEach(({ v, l }) => {
            grid.insertAdjacentHTML('beforeend',
                `<div class="info-cell">
                    <div class="info-cell-value">${v}</div>
                    <div class="info-cell-label">${l}</div>
                </div>`
            );
        });
        panel.appendChild(grid);
    }

    // Pied : dimensions + date
    const footer = document.createElement('div');
    footer.className = 'info-footer';
    footer.insertAdjacentHTML('beforeend',
        `<div class="info-dims">${photo.width} × ${photo.height} px</div>`
    );
    const dateStr = formatDate(meta.DateTimeOriginal || meta.CreateDate);
    if (dateStr) {
        footer.insertAdjacentHTML('beforeend', `<div class="info-date">${dateStr}</div>`);
    }
    panel.appendChild(footer);
}

// ----- Overlay ---------------------------------------------

function openOverlay(photo) {
    const overlay = document.getElementById('gallery-overlay');
    const content = document.getElementById('overlay-content');
    const img     = document.getElementById('overlay-img');

    img.src = buildUrl(photo.public_id, FULL_TRANSFORM);
    img.alt = photo.categories.map(c => CATEGORY_LABELS[c] || c).join(', ');

    buildInfoPanel(photo);

    // Paysage → infos en bas, portrait → infos à droite
    content.className = photo.width > photo.height ? 'landscape' : 'portrait';

    overlay.classList.add('open');
}

function closeOverlay() {
    document.getElementById('gallery-overlay').classList.remove('open');
    // Vide le src pour libérer le chargement en cours
    document.getElementById('overlay-img').src = '';
}


// ----- Init ------------------------------------------------

function initGallery() {
    buildSidebarFilters();

    // Synchronise #left-bar avec la sidebar (CSS ne peut pas remonter au parent/précédent)
    const sidebar = document.getElementById('sidebar');
    const leftBar = document.getElementById('left-bar');
    sidebar.addEventListener('mouseenter', () => { leftBar.style.width = '180px'; });
    sidebar.addEventListener('mouseleave', () => { leftBar.style.width = '';      });

    // Fermeture overlay : clic sur le fond, bouton ×, touche Échap
    document.getElementById('overlay-close').addEventListener('click', closeOverlay);
    document.getElementById('gallery-overlay').addEventListener('click', e => {
        if (e.target === e.currentTarget) closeOverlay();
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeOverlay();
    });

    fetchAllPhotos()
        .then(photos => {
            allPhotos = shuffle(photos);
            renderGallery(allPhotos);
        })
        .catch(err => {
            console.error('Erreur chargement galerie :', err);
            document.getElementById('gallery-grid').innerHTML =
                '<p style="color:#f88;padding:1em 0">' +
                'Impossible de charger les photos.<br>' +
                'Vérifie que CLOUDINARY_API_KEY et CLOUDINARY_API_SECRET sont remplis dans config.php.' +
                '</p>';
        });
}

// Le script est chargé en fin de body : le DOM est déjà disponible
initGallery();
