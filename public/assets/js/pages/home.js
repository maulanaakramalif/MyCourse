/* home - dipindahkan dari views/home.php */

// 1. Mobile Navigation Drawer
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const mobileDrawer = document.getElementById('mobileDrawer');
if (mobileMenuBtn && mobileDrawer) {
    mobileMenuBtn.addEventListener('click', () => {
        mobileDrawer.classList.toggle('open');
    });
    mobileDrawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => mobileDrawer.classList.remove('open'));
    });
}

// 2. Interactive Hero Simulator
const simTabs = document.querySelectorAll('[data-sim-target]');
const simPanes = document.querySelectorAll('[data-sim-pane]');

function setSimStep(index) {
    simTabs.forEach((tab) => {
        tab.classList.toggle('active', Number(tab.dataset.simTarget) === index);
    });
    simPanes.forEach((pane) => {
        pane.classList.toggle('active', Number(pane.dataset.simPane) === index);
    });
}

simTabs.forEach((tab) => {
    tab.addEventListener('click', () => setSimStep(Number(tab.dataset.simTarget)));
});

document.querySelectorAll('[data-sim-next]').forEach((btn) => {
    btn.addEventListener('click', () => setSimStep(Number(btn.dataset.simNext)));
});

// Simulator Stage 1: Toggle sample file name
const simFileToggle = document.getElementById('simFileToggle');
const simFileName = document.getElementById('simFileName');
const sampleFiles = ['berkas_rpl_4342601070.pdf', 'ktm_pasfoto_4342601070.zip'];
let fileIdx = 0;
if (simFileToggle && simFileName) {
    simFileToggle.addEventListener('click', () => {
        fileIdx = (fileIdx + 1) % sampleFiles.length;
        simFileName.textContent = sampleFiles[fileIdx];
    });
}

// Simulator Stage 2: Operator approve/reject toggle
const simBtnApprove = document.getElementById('simBtnApprove');
const simBtnReject = document.getElementById('simBtnReject');
const simVerifBadge = document.getElementById('simVerifBadge');
const simScheduleBox = document.getElementById('simScheduleBox');

if (simBtnApprove && simBtnReject && simVerifBadge && simScheduleBox) {
    simBtnApprove.addEventListener('click', () => {
        simBtnApprove.classList.add('selected-ok');
        simBtnReject.classList.remove('selected-no');
        simVerifBadge.className = 'sim-pill pill-green';
        simVerifBadge.textContent = 'Terverifikasi';
        simScheduleBox.style.background = '#f0f9ff';
        simScheduleBox.style.borderColor = '#bae6fd';
        simScheduleBox.style.color = '#0369a1';
        simScheduleBox.innerHTML = '<i class="fa-solid fa-calendar-check"></i> <strong>Jadwal Asesmen:</strong> Gedung TA lt 8 &bull; 18 Des 2026 &bull; 12:00 WIB';
    });

    simBtnReject.addEventListener('click', () => {
        simBtnReject.classList.add('selected-no');
        simBtnApprove.classList.remove('selected-ok');
        simVerifBadge.className = 'sim-pill pill-red';
        simVerifBadge.textContent = 'Ditolak';
        simScheduleBox.style.background = '#fef2f2';
        simScheduleBox.style.borderColor = '#fecaca';
        simScheduleBox.style.color = '#b91c1c';
        simScheduleBox.innerHTML = '<i class="fa-solid fa-comment-dots"></i> <strong>Catatan:</strong> Scan KTM kurang jelas, silakan periksa kembali di Riwayat.';
    });
}

// Simulator Stage 3 -> 4: Live Score Threshold (>= 70)
const simScoreSlider = document.getElementById('simScoreSlider');
const simScoreDisplay = document.getElementById('simScoreDisplay');
const simScoreStatusBadge = document.getElementById('simScoreStatusBadge');
const simCertApproved = document.getElementById('simCertApproved');
const simCertBlocked = document.getElementById('simCertBlocked');
const simCertScore = document.getElementById('simCertScore');
const simBlockedScore = document.getElementById('simBlockedScore');

function syncScoreUI(val) {
    const score = Number(val);
    const passed = score >= 70;
    if (simScoreDisplay) simScoreDisplay.textContent = score;
    if (simScoreStatusBadge) {
        simScoreStatusBadge.className = passed ? 'sim-pill pill-green' : 'sim-pill pill-red';
        simScoreStatusBadge.innerHTML = passed ?
            '<i class="fa-solid fa-circle-check"></i> LULUS' :
            '<i class="fa-solid fa-circle-xmark"></i> TIDAK LULUS';
    }
    if (simCertApproved && simCertBlocked) {
        simCertApproved.style.display = passed ? 'block' : 'none';
        simCertBlocked.style.display = passed ? 'none' : 'block';
    }
    if (simCertScore) simCertScore.textContent = score;
    if (simBlockedScore) simBlockedScore.textContent = score;
}

if (simScoreSlider) {
    simScoreSlider.addEventListener('input', (e) => syncScoreUI(e.target.value));
    syncScoreUI(simScoreSlider.value);
}

// 3. Interactive 4-Step Workflow Inspector
const workflowData = [{
        code: 'TAHAP 01 / 04',
        actor: 'Peserta',
        title: 'Pendaftaran & Unggah Berkas',
        desc: 'Mahasiswa mendaftar akun dengan NIM, email, dan nomor telepon unik, lalu memilih skema sertifikasi yang kuotanya masih tersedia.',
        bullets: [
            'Data diri (Nama, NIM, Email) terisi otomatis dari akun yang login.',
            'Unggah 1 file gabungan (Pas Foto & KTM/KTP) format PDF, ZIP, atau RAR maksimal 5 MB.',
            'Progres langsung tercatat di stepper Dashboard Peserta & Riwayat Pendaftaran.'
        ],
        rule: 'Selama masih ada pengajuan sertifikasi yang sedang berjalan, formulir pendaftaran baru terkunci otomatis agar peserta fokus menyelesaikan satu proses hingga tuntas.'
    },
    {
        code: 'TAHAP 02 / 04',
        actor: 'Operator',
        title: 'Validasi Operator & Penjadwalan',
        desc: 'Operator jurusan memeriksa berkas yang masuk dan memastikan skema memiliki jadwal serta asesor penguji yang siap bertugas.',
        bullets: [
            'Operator meninjau berkas PDF peserta dan mengubah status menjadi Terverifikasi atau Ditolak.',
            'Jika ditolak, operator mengisi catatan alasan yang tampil langsung di riwayat peserta.',
            'Jadwal ujian mencakup nama jadwal, waktu, tempat ruangan, tanggal, serta penugasan Asesor.'
        ],
        rule: 'Status jadwal tersinkronisasi otomatis menjadi Terjadwal, Berlangsung, atau Selesai sesuai tanggal pelaksanaan.'
    },
    {
        code: 'TAHAP 03 / 04',
        actor: 'Asesor',
        title: 'Pelaksanaan Ujian & Input Nilai',
        desc: 'Asesor memantau jadwal terdekat dan daftar peserta yang ditugaskan, lalu memasukkan nilai akhir setelah asesmen selesai.',
        bullets: [
            'Dashboard Asesor menampilkan ringkasan jumlah jadwal, peserta terdaftar, sudah dinilai, dan belum dinilai.',
            'Form penilaian menerima angka 0 sampai 100 dan langsung menghitung status kelulusan.',
            'Asesor dapat meninjau ulang atau memperbarui nilai pada menu Riwayat Penilaian.'
        ],
        rule: 'Batas kelulusan sistem adalah nilai 70. Nilai >= 70 otomatis berstatus Lulus, sedangkan < 70 berstatus Tidak Lulus.'
    },
    {
        code: 'TAHAP 04 / 04',
        actor: 'Operator',
        title: 'Penerbitan & Unduh Sertifikat',
        desc: 'Untuk peserta yang dinyatakan lulus, Operator mengunggah file sertifikat PDF beserta nomor sertifikat resmi agar dapat diunduh peserta.',
        bullets: [
            'Peserta melihat nilai akhir dan status kelulusan di menu Hasil Asesmen.',
            'Tombol Unduh Sertifikat (PDF) aktif secara otomatis apabila status Lulus dan file telah diterbitkan.',
            'Operator juga dapat mengekspor rekapitulasi pendaftar, lulus, dan gagal per skema dalam bentuk PDF.'
        ],
        rule: 'Peserta berstatus Tidak Lulus atau yang sertifikatnya belum diunggah Operator tidak dapat mengunduh dokumen sertifikat.'
    }
];

const stepNodes = document.querySelectorAll('#workflowRail .step-node');
const inspStageCode = document.getElementById('inspStageCode');
const inspActor = document.getElementById('inspActor');
const inspTitle = document.getElementById('inspTitle');
const inspDesc = document.getElementById('inspDesc');
const inspBullets = document.getElementById('inspBullets');
const inspRule = document.getElementById('inspRule');

stepNodes.forEach((node) => {
    node.addEventListener('click', () => {
        const idx = Number(node.dataset.step);
        const data = workflowData[idx];
        if (!data) return;

        stepNodes.forEach((n) => n.classList.remove('active'));
        node.classList.add('active');

        inspStageCode.textContent = data.code;
        inspActor.textContent = data.actor;
        inspTitle.textContent = data.title;
        inspDesc.textContent = data.desc;
        inspRule.textContent = data.rule;
        inspBullets.innerHTML = data.bullets
            .map((b) => `<li><i class="fa-solid fa-check"></i><span>${b}</span></li>`)
            .join('');
    });
});

// 3b. FX: reveal, autoplay workflow, bento tilt
(function () {
    const cara = document.getElementById('cara-kerja');
    const bentoGrid = document.querySelector('.bento-grid');
    const bento = bentoGrid ? bentoGrid.closest('section') : null;
    if (bento) bento.classList.add('bento-section');

    // ---- reveal on scroll ----
    const mark = (el, type, i) => { if (!el) return; el.classList.add('rv'); el.dataset.rv = type; el.style.setProperty('--i', i); };
    if (cara) {
        mark(cara.querySelector('.section-head'), 'up', 0);
        cara.querySelectorAll('.step-node').forEach((el, i) => mark(el, 'left', i));
        mark(cara.querySelector('.workflow-inspector'), 'right', 1);
    }
    if (bento) {
        mark(bento.querySelector('.section-head'), 'up', 0);
        bento.querySelectorAll('.bento-card').forEach((el, i) => mark(el, 'pop', i));
        const icons = ['fa-route', 'fa-user-shield', 'fa-calendar-check', 'fa-file-signature'];
        bento.querySelectorAll('.bento-card').forEach((el, i) => {
            const ic = document.createElement('i');
            ic.className = 'fa-solid ' + icons[i % icons.length] + ' bento-deco';
            ic.setAttribute('aria-hidden', 'true');
            el.appendChild(ic);
        });
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { threshold: 0.15, rootMargin: '0px 0px -6% 0px' });
    document.querySelectorAll('.rv').forEach((el) => io.observe(el));

    // ---- bento: spotlight + tilt ----
    if (window.matchMedia('(hover: hover)').matches) {
        document.querySelectorAll('.bento-card').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect();
                const x = e.clientX - r.left, y = e.clientY - r.top;
                card.style.setProperty('--mx', x + 'px');
                card.style.setProperty('--my', y + 'px');
                card.style.setProperty('--ry', ((x / r.width - 0.5) * 7).toFixed(2) + 'deg');
                card.style.setProperty('--rx', ((0.5 - y / r.height) * 7).toFixed(2) + 'deg');
            });
            card.addEventListener('mouseleave', () => {
                card.style.setProperty('--rx', '0deg');
                card.style.setProperty('--ry', '0deg');
            });
        });
    }

    // ---- workflow: autoplay + progress rail ----
    const rail = document.getElementById('workflowRail');
    const nodes = rail ? Array.from(rail.querySelectorAll('.step-node')) : [];
    const shell = cara ? cara.querySelector('.workflow-shell') : null;
    const insp = cara ? cara.querySelector('.workflow-inspector') : null;
    if (!nodes.length || !shell) return;
    const DELAY = 5200;
    let idx = 0, timer = null, inView = false, hover = false;

    const sync = (i) => {
        idx = i;
        nodes.forEach((n, k) => n.classList.toggle('passed', k < i));
        rail.style.setProperty('--prog', nodes.length > 1 ? i / (nodes.length - 1) : 0);
        if (insp) { insp.classList.remove('swap'); void insp.offsetWidth; insp.classList.add('swap'); }
    };
    const restartBar = () => {
        nodes.forEach((n) => n.classList.remove('run'));
        if (inView && !hover) { void nodes[idx].offsetWidth; nodes[idx].classList.add('run'); }
    };
    const schedule = () => {
        clearTimeout(timer);
        restartBar();
        if (!inView || hover) return;
        timer = setTimeout(() => nodes[(idx + 1) % nodes.length].click(), DELAY);
    };
    const measure = () => rail.style.setProperty('--half', (nodes[0].offsetHeight / 2) + 'px');

    nodes.forEach((n, i) => n.addEventListener('click', () => { sync(i); schedule(); }));
    shell.addEventListener('mouseenter', () => { hover = true; schedule(); });
    shell.addEventListener('mouseleave', () => { hover = false; schedule(); });
    new IntersectionObserver((e) => { inView = e[0].isIntersecting; schedule(); }, { threshold: 0.35 }).observe(shell);
    window.addEventListener('resize', measure);
    window.addEventListener('load', measure);
    measure();
    sync(0);
})();

// 3c. FX layer 2 (visual saja, tidak mengubah teks)
(function () {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const cara = document.getElementById('cara-kerja');
    const bento = document.querySelector('.bento-section');

    [cara, bento].forEach((sec) => {
        if (!sec) return;
        const t = sec.querySelector('.section-title');
        if (t) t.classList.add('fx-title');
        if (reduce) return;
        const wrap = document.createElement('div');
        wrap.className = 'fx-dots';
        wrap.setAttribute('aria-hidden', 'true');
        for (let i = 0; i < 24; i++) {
            const d = document.createElement('span');
            const size = 3 + Math.random() * 6;
            d.style.cssText = 'left:' + (Math.random() * 100).toFixed(1) + '%;width:' + size.toFixed(1) + 'px;height:' + size.toFixed(1) +
                'px;animation-duration:' + (9 + Math.random() * 10).toFixed(1) + 's;animation-delay:-' + (Math.random() * 14).toFixed(1) +
                's;--dx:' + Math.round(-60 + Math.random() * 120) + 'px';
            wrap.appendChild(d);
        }
        sec.appendChild(wrap);
    });

    const hoverOK = window.matchMedia('(hover: hover)').matches;

    // step: spotlight mengikuti kursor + garis pindai inspector saat tahap berganti
    if (cara) {
        if (hoverOK) {
            cara.querySelectorAll('.step-node').forEach((n) => {
                n.addEventListener('mousemove', (e) => {
                    const r = n.getBoundingClientRect();
                    n.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                    n.style.setProperty('--my', (e.clientY - r.top) + 'px');
                });
            });
        }
        const insp = cara.querySelector('.workflow-inspector');
        if (insp) {
            const spot = document.createElement('div'); spot.className = 'insp-spot'; spot.setAttribute('aria-hidden', 'true');
            const scan = document.createElement('div'); scan.className = 'insp-scan'; scan.setAttribute('aria-hidden', 'true');
            insp.appendChild(spot); insp.appendChild(scan);
            if (hoverOK) {
                insp.addEventListener('mousemove', (e) => {
                    const r = insp.getBoundingClientRect();
                    insp.style.setProperty('--sx', (e.clientX - r.left) + 'px');
                    insp.style.setProperty('--sy', (e.clientY - r.top) + 'px');
                });
            }
            cara.querySelectorAll('.step-node').forEach((n) => n.addEventListener('click', () => {
                scan.classList.remove('go'); void scan.offsetWidth; scan.classList.add('go');
            }));
        }
    }

    // bento: parallax kedalaman saat scroll
    if (bento && !reduce) {
        const cards = Array.from(bento.querySelectorAll('.bento-card'));
        const depth = [18, 18, 10, 10];
        const tick = () => {
            const vh = window.innerHeight;
            cards.forEach((c, i) => {
                const r = c.getBoundingClientRect();
                if (r.bottom < -100 || r.top > vh + 100) return;
                const off = ((r.top + r.height / 2) - vh / 2) / vh;
                c.style.translate = '0 ' + (-off * depth[i % depth.length]).toFixed(1) + 'px';
            });
        };
        window.addEventListener('scroll', () => requestAnimationFrame(tick), { passive: true });
        window.addEventListener('resize', tick);
        tick();
    }
})();

// 4. Sertifikasi: pinned, kartu bergeser horizontal hanya saat scroll vertikal
(function () {
    const sec = document.getElementById('peran-pengguna');
    const sticky = document.getElementById('scSticky');
    const track = document.getElementById('scTrack');
    if (!sec || !sticky || !track) return;
    const carousel = document.getElementById('scCarousel');
    const cards = Array.from(track.querySelectorAll('.sc-card'));
    const n = cards.length;
    const prev = document.getElementById('scPrev');
    const next = document.getElementById('scNext');
    const bar = document.getElementById('scProgress');
    const num = document.getElementById('scNum');
    const big = document.getElementById('scBig');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const pad = (v) => String(v).padStart(2, '0');
    let current = -1, maxX = 0;

    const xOf = (i) => cards[i].offsetLeft + cards[i].offsetWidth / 2 - track.clientWidth / 2;

    const update = () => {
        const top = sec.getBoundingClientRect().top;
        const x = maxX > 0 ? Math.min(maxX, Math.max(0, -top)) : 0;
        const p = maxX > 0 ? x / maxX : 0;
        track.style.transform = 'translate3d(' + (-x).toFixed(1) + 'px,0,0)';
        const mid = x + track.clientWidth / 2;
        let best = 0, bd = Infinity;
        cards.forEach((c, i) => {
            const w = c.offsetWidth || 320;
            const dist = (c.offsetLeft + w / 2 - mid) / (w + 22);
            const t = Math.max(-1.5, Math.min(1.5, dist));
            const at = Math.min(1, Math.abs(t));
            c.style.setProperty('--t', t.toFixed(3));
            c.style.setProperty('--at', at.toFixed(3));
            if (!reduce) {
                c.style.rotate = '0 1 0 ' + (-t * 16).toFixed(2) + 'deg';
                c.style.scale = (1 - at * 0.08).toFixed(3);
                c.style.translate = '0 ' + (at * 14).toFixed(1) + 'px';
            }
            if (Math.abs(dist) < bd) { bd = Math.abs(dist); best = i; }
        });
        const vis = Math.max(100 / n, 12);
        bar.style.width = vis + '%';
        bar.style.left = p * (100 - vis) + '%';
        prev.disabled = best <= 0;
        next.disabled = best >= n - 1;
        if (best !== current) {
            current = best;
            cards.forEach((c, i) => c.classList.toggle('active', i === best));
            if (num) { num.textContent = pad(best + 1); num.classList.remove('tick'); void num.offsetWidth; num.classList.add('tick'); }
            if (big) { big.textContent = pad(best + 1); big.classList.remove('tick'); void big.offsetWidth; big.classList.add('tick'); }
            if (carousel) carousel.style.setProperty('--glow', cards[best].dataset.glow || '#38bdf8');
        }
    };

    const layout = () => {
        maxX = n > 1 ? Math.max(0, xOf(n - 1)) : 0;
        sec.style.height = (sticky.offsetHeight + maxX) + 'px';
        update();
    };

    const goTo = (i) => {
        i = Math.max(0, Math.min(n - 1, i));
        const top = sec.getBoundingClientRect().top + window.scrollY;
        window.scrollTo({ top: top + Math.max(0, xOf(i)), behavior: 'smooth' });
    };
    prev.addEventListener('click', () => goTo(current - 1));
    next.addEventListener('click', () => goTo(current + 1));

    window.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
    window.addEventListener('resize', layout);
    window.addEventListener('load', layout);

    const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { threshold: 0.15 });
    cards.forEach((c) => io.observe(c));

    layout();
})();

// 4b. Orbit perangkat: desktop, tablet, HP berputar mengelilingi
(function () {
    const stage = document.getElementById('deviceStudioBg');
    const lap = document.getElementById('mockupLaptop');
    const ph = document.getElementById('mockupPhone');
    const tab = document.getElementById('mockupTablet');
    if (!stage || !lap || !ph || !tab) return;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const items = [
        { el: lap, base: 0.76, ang: 0 },
        { el: ph, base: 0.95, ang: 120 },
        { el: tab, base: 0.8, ang: 240 }
    ];
    const mk = (cls) => { const d = document.createElement('div'); d.className = cls; d.setAttribute('aria-hidden', 'true'); stage.appendChild(d); return d; };
    const ring = mk('orbit-ring'), floor = mk('orbit-floor'), sat1 = mk('orbit-sat'), sat2 = mk('orbit-sat');
    sat2.style.transform = 'scale(.6)';
    let W = 0, k = 1, R = 0, Ry = 0;
    let rot = 0, target = null, hold = 0, hover = false, cur = 18, visible = true, raf = 0, last = performance.now();
    const SPEED = 18; // derajat per detik

    const measure = () => {
        W = stage.clientWidth; k = Math.max(0.55, Math.min(1.1, W / 560));
        R = W * 0.235; Ry = 26 * k;
        ring.style.width = (R * 2) + 'px'; ring.style.height = (Ry * 2 + 10) + 'px';
        floor.style.width = (R * 2.2) + 'px'; floor.style.height = (Ry * 2 + 40) + 'px';
    };

    const render = () => {
        items.forEach((it) => {
            const th = (it.ang + rot) * Math.PI / 180;
            const s = Math.sin(th), c = Math.cos(th);
            const depth = (c + 1) / 2;                       // 1 = paling depan
            const x = R * s, y = Ry * c;
            const sc = it.base * k * (0.72 + 0.28 * depth);
            const el = it.el;
            el.style.translate = 'calc(-50% + ' + x.toFixed(1) + 'px) calc(-50% + ' + y.toFixed(1) + 'px)';
            el.style.rotate = '0 1 0 ' + (-s * 16).toFixed(1) + 'deg';
            el.style.scale = sc.toFixed(3);
            el.style.zIndex = Math.round(5 + depth * 20);
            el.style.opacity = (0.78 + 0.22 * depth).toFixed(2);
            el.style.filter = 'blur(' + ((1 - depth) * 1.3).toFixed(2) + 'px) drop-shadow(0 ' + (12 + depth * 14).toFixed(0) + 'px ' + (16 + depth * 12).toFixed(0) + 'px rgba(15,23,42,' + (0.12 + 0.16 * depth).toFixed(2) + '))';
        });
        [[sat1, rot * 1.7 + 40], [sat2, -rot * 1.1 + 200]].forEach(([d, a]) => {
            const th = a * Math.PI / 180;
            d.style.translate = (R * 1.04 * Math.sin(th)).toFixed(1) + 'px ' + ((Ry + 5) * Math.cos(th)).toFixed(1) + 'px';
            d.style.zIndex = Math.cos(th) > 0 ? 40 : 2;
        });
    };

    const tick = (now) => {
        const dt = Math.min(0.05, (now - last) / 1000); last = now;
        if (target !== null) {
            const d = ((target - rot) % 360 + 540) % 360 - 180;
            rot += d * Math.min(1, dt * 6);
            if (Math.abs(d) < 0.3) { rot += d; target = null; hold = 3.5; }
        } else if (hold > 0) {
            hold -= dt;
        } else {
            cur += ((hover ? 0 : SPEED) - cur) * Math.min(1, dt * 3);
            rot += cur * dt;
        }
        render();
        raf = (visible && !reduce) ? requestAnimationFrame(tick) : 0;
    };
    const start = () => { if (!raf && visible && !reduce) { last = performance.now(); raf = requestAnimationFrame(tick); } };

    items.forEach((it) => it.el.addEventListener('click', () => {
        target = -it.ang; hold = 0;
        if (reduce) { rot = target; render(); } else start();
    }));
    stage.addEventListener('mouseenter', () => { hover = true; });
    stage.addEventListener('mouseleave', () => { hover = false; });
    new IntersectionObserver((en) => { visible = en[0].isIntersecting; if (visible) start(); }, { threshold: 0.05 }).observe(stage);
    window.addEventListener('resize', () => { measure(); render(); });
    measure(); render(); start();
})();

// 5. Scheme Availability Filter
const filterBtns = document.querySelectorAll('#schemeFilters .filter-pill');
const schemeCards = document.querySelectorAll('#schemesGrid .scheme-card');

filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        filterBtns.forEach((b) => b.classList.toggle('active', b === btn));
        schemeCards.forEach((card) => {
            const match = filter === 'all' || card.dataset.status === filter;
            card.style.display = match ? 'flex' : 'none';
        });
    });
});

// 6. FAQ Accordion
document.querySelectorAll('.faq-trigger').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const item = trigger.closest('.faq-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item').forEach((el) => el.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    });
});

// 7. Interactive Multi-Device Showcase (Desktop + Mobile Sync)
const deviceRoleButtons = document.querySelectorAll('[data-device-role]');
const desktopPanes = document.querySelectorAll('[data-device-pane]');
const mobilePanes = document.querySelectorAll('[data-mobile-pane]');
const stageRoleLabel = document.getElementById('stageRoleLabel');
const desktopTopTitle = document.getElementById('desktopTopTitle');
const desktopAvatar = document.getElementById('desktopAvatar');
const mobileRoleChip = document.getElementById('mobileRoleChip');

const roleMeta = {
    peserta: { label: 'Tampilan Peserta • Desktop & Mobile', title: 'Dashboard Peserta', avatar: 'PS', chip: 'Peserta' },
    asesor: { label: 'Tampilan Asesor • Desktop & Mobile', title: 'Dashboard Assessor', avatar: 'AS', chip: 'Asesor' },
    operator: { label: 'Tampilan Operator • Desktop & Mobile', title: 'Dashboard Operator', avatar: 'OP', chip: 'Operator' }
};

deviceRoleButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
        const role = btn.dataset.deviceRole;
        deviceRoleButtons.forEach((b) => b.classList.toggle('active', b === btn));
        desktopPanes.forEach((p) => p.classList.toggle('active', p.dataset.devicePane === role));
        mobilePanes.forEach((p) => p.classList.toggle('active', p.dataset.mobilePane === role));
        const meta = roleMeta[role];
        if (meta) {
            if (stageRoleLabel) stageRoleLabel.textContent = meta.label;
            if (desktopTopTitle) desktopTopTitle.textContent = meta.title;
            if (desktopAvatar) desktopAvatar.textContent = meta.avatar;
            if (mobileRoleChip) mobileRoleChip.textContent = meta.chip;
        }
    });
});

// Device Focus Toggle (Desktop <-> Mobile)
const mockupLaptop = document.getElementById('mockupLaptop');
const mockupPhone = document.getElementById('mockupPhone');
const mockupTablet = document.getElementById('mockupTablet');

if (mockupLaptop && mockupPhone) {
    mockupLaptop.addEventListener('click', () => {
        mockupLaptop.classList.add('is-focused');
        mockupPhone.classList.remove('is-focused');
    });
    mockupPhone.addEventListener('click', (e) => {
        e.stopPropagation();
        mockupPhone.classList.add('is-focused');
        mockupLaptop.classList.remove('is-focused');
    });
}

// Subtle 3D Parallax on Desktop Pointer Move
const deviceStudioBg = document.getElementById('deviceStudioBg');
if (deviceStudioBg && mockupLaptop && mockupPhone && window.matchMedia('(pointer: fine)').matches) {
    deviceStudioBg.addEventListener('mousemove', (e) => {
        const rect = deviceStudioBg.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;
        mockupLaptop.style.transform = `rotateY(${x * 6}deg) rotateX(${-y * 4}deg)`;
        mockupPhone.style.transform = mockupPhone.classList.contains('is-focused')
            ? `translate(${x * 10}px, ${y * 6 - 6}px) scale(1.04)`
            : `translate(${x * 10}px, ${y * 6}px)`;
        if (mockupTablet) {
            mockupTablet.style.transform = `translate(${-x * 6}px, ${-y * 4}px)`;
        }
    });
    deviceStudioBg.addEventListener('mouseleave', () => {
        mockupLaptop.style.transform = '';
        mockupPhone.style.transform = '';
        if (mockupTablet) mockupTablet.style.transform = '';
    });
}

// Sync Peserta Stepper & Pages across Desktop & Mobile
const stepPageMeta = {
    1: { topTitle: 'Pendaftaran Sertikom', mobileText: '1/4: Pendaftaran' },
    2: { topTitle: 'Riwayat Pendaftaran', mobileText: '2/4: Validasi' },
    3: { topTitle: 'Jadwal Asesmen', mobileText: '3/4: Ujian' },
    4: { topTitle: 'Hasil Asesmen', mobileText: '4/4: Hasil' }
};
let currentSyncStep = 1;
const desktopStepBtns = document.querySelectorAll('#desktopStepper .mini-step-btn');
const desktopSideItems = document.querySelectorAll('[data-side-step]');
const desktopPesertaPages = document.querySelectorAll('[data-peserta-page]');
const mobilePesertaPages = document.querySelectorAll('[data-mobile-step]');
const mobileStepText = document.getElementById('mobileStepText');
const mobileStepBar = document.getElementById('mobileStepBar');
const mobileNextStepBtn = document.getElementById('mobileNextStepBtn');

function applySyncStep(step) {
    currentSyncStep = step;
    desktopStepBtns.forEach((btn) => {
        const s = Number(btn.dataset.syncStep);
        btn.classList.toggle('done', s < step);
        btn.classList.toggle('current', s === step);
    });
    desktopSideItems.forEach((item) => {
        item.classList.toggle('active', Number(item.dataset.sideStep) === step);
    });
    desktopPesertaPages.forEach((pane) => {
        pane.classList.toggle('active', Number(pane.dataset.pesertaPage) === step);
    });
    mobilePesertaPages.forEach((pane) => {
        pane.classList.toggle('active', Number(pane.dataset.mobileStep) === step);
    });
    const meta = stepPageMeta[step];
    if (meta) {
        if (desktopTopTitle) desktopTopTitle.textContent = meta.topTitle;
        if (mobileStepText) mobileStepText.textContent = meta.mobileText;
    }
    if (mobileStepBar) mobileStepBar.style.width = `${step * 25}%`;
}

desktopStepBtns.forEach((btn) => {
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        applySyncStep(Number(btn.dataset.syncStep));
    });
});
desktopSideItems.forEach((item) => {
    item.addEventListener('click', (e) => {
        e.stopPropagation();
        applySyncStep(Number(item.dataset.sideStep));
    });
});
if (mobileNextStepBtn) {
    mobileNextStepBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        applySyncStep(currentSyncStep >= 4 ? 1 : currentSyncStep + 1);
    });
}

// Sync Asesor Score across Desktop & Mobile
const desktopScoreSlider = document.getElementById('desktopScoreSlider');
const desktopScoreVal = document.getElementById('desktopScoreVal');
const desktopScoreBadge = document.getElementById('desktopScoreBadge');
const desktopCertState = document.getElementById('desktopCertState');
const mobileScoreVal = document.getElementById('mobileScoreVal');
const mobileScoreBadge = document.getElementById('mobileScoreBadge');
const mobileCertNote = document.getElementById('mobileCertNote');

function applySyncScore(val) {
    const score = Number(val);
    const passed = score >= 70;
    if (desktopScoreSlider) desktopScoreSlider.value = score;
    if (desktopScoreVal) desktopScoreVal.textContent = score;
    if (mobileScoreVal) mobileScoreVal.textContent = score;
    if (desktopScoreBadge) {
        desktopScoreBadge.className = `mini-badge ${passed ? 'ok' : 'err'}`;
        desktopScoreBadge.textContent = passed ? 'LULUS' : 'TIDAK LULUS';
    }
    if (mobileScoreBadge) {
        mobileScoreBadge.className = `mini-badge ${passed ? 'ok' : 'err'}`;
        mobileScoreBadge.textContent = passed ? 'LULUS' : 'TIDAK LULUS';
    }
    if (desktopCertState) {
        desktopCertState.textContent = passed ? 'Siap Diterbitkan' : 'Terkunci (< 70)';
        desktopCertState.style.color = passed ? '#15803d' : '#b91c1c';
    }
    if (mobileCertNote) {
        mobileCertNote.textContent = passed ? 'Sertifikat PDF dapat diterbitkan' : 'Tidak lulus — sertifikat terkunci';
        mobileCertNote.style.color = passed ? '#15803d' : '#b91c1c';
    }
}

if (desktopScoreSlider) {
    desktopScoreSlider.addEventListener('input', (e) => applySyncScore(e.target.value));
    desktopScoreSlider.addEventListener('click', (e) => e.stopPropagation());
}
document.querySelectorAll('[data-mobile-preset]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        applySyncScore(btn.dataset.mobilePreset);
    });
});

// Sync Operator Verification Toggle across Desktop & Mobile
let isVerified = false;
const desktopVerifBadge = document.getElementById('desktopVerifBadge');
const mobileVerifBadge = document.getElementById('mobileVerifBadge');
const desktopToggleVerif = document.getElementById('desktopToggleVerif');
const mobileToggleVerif = document.getElementById('mobileToggleVerif');

function toggleSyncVerif(e) {
    e.stopPropagation();
    isVerified = !isVerified;
    [desktopVerifBadge, mobileVerifBadge].forEach((badge) => {
        if (!badge) return;
        badge.className = `mini-badge ${isVerified ? 'ok' : 'warn'}`;
        badge.textContent = isVerified ? 'Terverifikasi' : 'Pending';
    });
    if (desktopToggleVerif) {
        desktopToggleVerif.textContent = isVerified ? 'Reset' : 'Verifikasi';
        desktopToggleVerif.classList.toggle('alt', isVerified);
    }
}

if (desktopToggleVerif) desktopToggleVerif.addEventListener('click', toggleSyncVerif);
if (mobileToggleVerif) mobileToggleVerif.addEventListener('click', toggleSyncVerif);
