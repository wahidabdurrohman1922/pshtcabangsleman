<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07090e">
    <title>Mode:Maintenance | SIMASHTER</title>
    <style>
        :root{color-scheme:dark;--bg:#07090e;--panel:#0d111b;--red:#ef3340;--amber:#f5b942;--muted:#929bad;--line:rgba(255,255,255,.1)}
        *{box-sizing:border-box}
        html,body{margin:0;width:100%;min-height:100%;background:var(--bg);color:#f4f6fb;font-family:Inter,Segoe UI,Arial,sans-serif}
        body{min-height:100vh;overflow-x:hidden;background-image:linear-gradient(rgba(239,51,64,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(239,51,64,.045) 1px,transparent 1px);background-size:34px 34px}
        body:before,body:after{content:"";position:fixed;width:42vw;height:42vw;border-radius:50%;filter:blur(100px);opacity:.13;pointer-events:none;z-index:0}
        body:before{background:#d51f31;top:-20vw;left:-15vw}body:after{background:#c17b1d;right:-20vw;bottom:-25vw}
        .shell{position:relative;z-index:1;width:min(1440px,100%);min-height:100vh;margin:auto;padding:26px clamp(18px,4vw,58px) 18px;display:flex;flex-direction:column}
        header{display:flex;align-items:center;justify-content:space-between;gap:20px;padding-bottom:20px;border-bottom:1px solid var(--line)}
        .brand{display:flex;align-items:center;gap:14px}.brand-mark{width:46px;height:46px;object-fit:contain;border-radius:12px;background:#fff;padding:4px;box-shadow:0 0 28px #ed334533}
        .eyebrow{font-size:10px;letter-spacing:2px;color:var(--amber);font-weight:800}.brand h1{font-size:18px;margin:5px 0 0;letter-spacing:1px}.brand small{display:block;color:var(--muted);margin-top:4px;font-size:10px}
        .header-right{display:flex;align-items:center;gap:18px}.clock{text-align:right;font-variant-numeric:tabular-nums}.clock strong{font-size:20px;letter-spacing:2px}.clock small{display:block;color:var(--muted);font-size:10px;margin-top:4px}
        .coffee-btn{border:1px solid #ffe19a;border-radius:12px;padding:12px 17px;color:#211506;font-weight:900;background:linear-gradient(110deg,#facc15,#f59e0b,#f97316);box-shadow:0 8px 28px #f59e0b30;cursor:pointer;animation:coffeeBounce 2.8s ease-in-out infinite,coffeeBlink 3.5s linear infinite;transition:.2s}
        .coffee-btn:hover{transform:translateY(-3px) scale(1.03)}.coffee-icon{display:inline-block;margin-right:7px;animation:cupSpin 5s linear infinite}
        @keyframes coffeeBounce{0%,100%{translate:0 0}50%{translate:0 -4px}}@keyframes coffeeBlink{0%,90%,100%{filter:brightness(1)}94%{filter:brightness(1.25)}}@keyframes cupSpin{to{rotate:360deg}}
        main{flex:1;display:grid;grid-template-columns:minmax(320px,.86fr) minmax(450px,1.14fr);gap:clamp(24px,4vw,58px);align-items:center;padding:30px 0}
        .status-line{display:inline-flex;align-items:center;gap:9px;border:1px solid #ef334055;background:#ef334015;color:#ff858d;padding:8px 12px;border-radius:99px;font-size:10px;font-weight:800;letter-spacing:1.2px}
        .pulse{width:7px;height:7px;border-radius:50%;background:#ff4653;box-shadow:0 0 0 0 #ff465399;animation:pulse 1.6s infinite}@keyframes pulse{to{box-shadow:0 0 0 9px transparent}}
        h2{font-size:clamp(34px,4vw,56px);line-height:1.03;letter-spacing:-1.7px;margin:20px 0 14px}.accent{color:var(--amber)}.lead{font-size:14px;line-height:1.8;color:#aeb6c5;max-width:560px}.server-card{margin-top:25px;border:1px solid var(--line);border-radius:13px;background:#0c111bcc;padding:15px 17px;display:grid;grid-template-columns:1fr auto;gap:8px}.server-card span{font-size:10px;color:var(--muted)}.server-card strong{font-size:11px;letter-spacing:1px}.server-state{color:#ff858d!important}
        .terminal{margin-top:16px;border:1px solid #293142;background:#060910;border-radius:13px;overflow:hidden;box-shadow:0 18px 45px #0008}.terminal-head{display:flex;align-items:center;justify-content:space-between;padding:10px 13px;background:#111724;border-bottom:1px solid var(--line);font-size:10px;color:#b7c0d0}.dots{display:flex;gap:5px}.dots i{width:7px;height:7px;border-radius:50%;background:#ef4650}.dots i:nth-child(2){background:#f5b942}.dots i:nth-child(3){background:#41c58a}.terminal-body{height:116px;padding:12px 14px;overflow:hidden;font:11px/1.75 ui-monospace,Consolas,monospace;color:#79dca9}.terminal-body p{margin:0;white-space:nowrap}.terminal-body .warn{color:#f4bd5b}.terminal-body .dim{color:#748196}
        .visual{position:relative;min-height:470px;border:1px solid #e33b4b44;border-radius:20px;background:radial-gradient(ellipse at 50% 42%,#24202a 0,#10131e 55%,#090c14 100%);box-shadow:inset 0 0 70px #e33b4b0b,0 22px 65px #0008;overflow:hidden}
        .visual:before{content:"";position:absolute;inset:12px;border:1px solid #ffffff0b;clip-path:polygon(0 0,70px 0,70px 1px,1px 1px,1px 70px,0 70px,0 0,100% 0,100% 70px,calc(100% - 1px) 70px,calc(100% - 1px) 1px,calc(100% - 70px) 1px,calc(100% - 70px) 0);pointer-events:none}
        .visual-label{position:absolute;top:20px;left:23px;color:#f5b942;font:9px ui-monospace,monospace;letter-spacing:1.5px}.visual svg{width:100%;height:100%;min-height:470px;display:block}
        .code-scroll{animation:codeMove 12s linear infinite}@keyframes codeMove{to{transform:translateY(-95px)}}.steam{stroke-dasharray:8 10;animation:steam 3.8s ease-in-out infinite}@keyframes steam{0%{opacity:0;transform:translateY(10px)}50%{opacity:.8}100%{opacity:0;transform:translateY(-24px)}}.head-shake{transform-origin:250px 230px;animation:shake 1.2s ease-in-out infinite}@keyframes shake{0%,100%{transform:rotate(0)}25%{transform:rotate(-1.7deg)}75%{transform:rotate(1.7deg)}}.spin{transform-origin:center;animation:spin 7s linear infinite}@keyframes spin{to{rotate:360deg}}.blink{animation:blink 1.2s steps(2) infinite}@keyframes blink{50%{opacity:.35}}
        footer{display:flex;justify-content:space-between;gap:15px;padding-top:14px;border-top:1px solid var(--line);font-size:9px;color:#758094;letter-spacing:.4px}
        .modal{position:fixed;inset:0;z-index:10;display:none;place-items:center;padding:18px;background:#02040bd9;backdrop-filter:blur(12px)}.modal.open{display:grid}.dialog{width:min(760px,100%);max-height:92vh;overflow:auto;border:1px solid #f5b94255;border-radius:18px;background:#101521;box-shadow:0 25px 90px #000b;padding:22px;position:relative}.dialog-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px}.dialog h3{margin:0;font-size:19px}.close{border:1px solid var(--line);background:#202838;color:#fff;border-radius:9px;width:36px;height:36px;font-size:20px;cursor:pointer}.donation-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.amounts{display:grid;grid-template-columns:1fr 1fr;gap:8px}.amount{border:1px solid #394356;border-radius:9px;padding:11px;background:#171f2d;color:#fff;cursor:pointer}.amount.active,.amount:hover{border-color:#f5b942;background:#f5b94218}.field{margin-top:12px}.field label{display:block;color:#aeb6c5;font-size:11px;margin-bottom:6px}.field input,.field textarea{width:100%;border:1px solid #394356;border-radius:9px;background:#090e18;color:#fff;padding:11px}.field textarea{min-height:70px;resize:vertical}.qris-card{border:1px dashed #59657a;border-radius:13px;padding:17px;text-align:center;background:#0a101b}.qris-mark{display:inline-block;border:2px solid #fff;border-radius:7px;padding:6px 16px;font-weight:1000;letter-spacing:3px;color:#fff;font-size:23px}.qris-placeholder{margin:16px auto 8px;width:170px;height:170px;border:1px solid #566174;border-radius:8px;background:repeating-linear-gradient(45deg,#192334 0 5px,#0b111d 5px 10px);display:grid;place-items:center;color:#f5b942;font-size:11px;padding:20px}.qris-note{font-size:10px;line-height:1.6;color:#ffcb76}.submit{margin-top:12px;width:100%;border:0;border-radius:10px;padding:13px;background:linear-gradient(100deg,#facc15,#f97316);font-weight:900;color:#211506;cursor:pointer}.smallnote{font-size:10px;color:#9ca7b8;line-height:1.6}
        @media(max-width:900px){.shell{padding:18px}main{grid-template-columns:1fr;padding:24px 0}.visual{min-height:360px}.visual svg{min-height:360px}.clock{display:none}}
        @media(min-width:901px) and (min-height:760px){.shell{height:100vh;overflow:hidden}main{min-height:0}.visual{height:min(64vh,590px)}}
        @media(max-width:560px){header{align-items:flex-start}.header-right{flex-direction:column;align-items:flex-end;gap:8px}.coffee-btn{font-size:10px;padding:10px}.brand h1{font-size:14px}.brand-mark{width:38px;height:38px}h2{font-size:38px}.visual{min-height:310px}.visual svg{min-height:310px}.donation-grid{grid-template-columns:1fr}.dialog{padding:16px}footer{flex-direction:column}}
    

/* =========================================================
   SIMASHTER MAINTENANCE - RESPONSIVE & INTERACTION UPDATE
   ========================================================= */

/* Mencegah halaman melebar ke samping */
html,
body {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

/* Menggunakan ukuran layar penuh */
body {
    min-height: 100dvh;
}

/* Modal donasi */
.modal {
    position: fixed;
    inset: 0;
    z-index: 9999;

    display: none;
    place-items: center;

    padding: 16px;

    background: rgba(2, 4, 11, .88);
    backdrop-filter: blur(12px);
}

.modal.open {
    display: grid;
    animation: modalFade .25s ease;
}

/* Jendela popup */
.dialog {
    position: relative;

    width: min(720px, 100%);
    max-height: min(88dvh, 760px);

    overflow-y: auto;
    overflow-x: hidden;

    border: 1px solid rgba(245, 185, 66, .4);
    border-radius: 18px;

    background: #101521;

    box-shadow: 0 25px 90px rgba(0,0,0,.7);

    animation: dialogEnter .35s cubic-bezier(.2,.8,.2,1);
}

/* Animasi popup */
@keyframes modalFade {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes dialogEnter {
    from {
        opacity: 0;
        transform: translateY(25px) scale(.96);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Tombol X */
.close {
    width: 38px;
    height: 38px;

    border: 1px solid rgba(255,255,255,.15);
    border-radius: 10px;

    color: white;
    background: #202838;

    font-size: 23px;
    cursor: pointer;

    transition: .25s ease;
}

.close:hover {
    background: #ef3340;
    transform: rotate(90deg) scale(1.08);
    box-shadow: 0 0 18px rgba(239,51,64,.5);
}

.close:active {
    transform: scale(.92);
}

/* Tombol pilihan nominal */
.amount {
    position: relative;
    overflow: hidden;

    transition:
        transform .22s ease,
        border-color .22s ease,
        background .22s ease,
        box-shadow .22s ease;
}

.amount:hover {
    transform: translateY(-3px);
    border-color: #f5b942;
    box-shadow: 0 7px 20px rgba(245,185,66,.15);
}

.amount:active {
    transform: scale(.96);
}

.amount.active {
    color: #f5b942;
    border-color: #f5b942;
    background: rgba(245,185,66,.15);
    box-shadow: 0 0 15px rgba(245,185,66,.15);
}

/* Input dan textarea */
.field input,
.field textarea {
    transition: .25s ease;
    outline: none;
}

.field input:hover,
.field textarea:hover {
    border-color: #718096;
}

.field input:focus,
.field textarea:focus {
    border-color: #f5b942;
    box-shadow: 0 0 0 3px rgba(245,185,66,.13);
    transform: translateY(-1px);
}

/* Tombol konfirmasi */
.submit {
    transition: .25s ease;
}

.submit:hover {
    transform: translateY(-3px);
    filter: brightness(1.12);
    box-shadow: 0 10px 25px rgba(249,115,22,.25);
}

.submit:active {
    transform: scale(.97);
}

.submit:disabled {
    opacity: .6;
    cursor: wait;
    transform: none;
}

/* Tampilan QRIS */
.qris-image {
    width: min(100%, 250px);
    aspect-ratio: 1 / 1;

    display: block;
    margin: 18px auto;

    object-fit: contain;

    padding: 10px;
    border-radius: 12px;

    background: white;
    cursor: zoom-in;

    transition: .3s ease;
}

.qris-image:hover {
    transform: scale(1.035);
    box-shadow: 0 0 28px rgba(245,185,66,.2);
}

/* Popup zoom QRIS */
.qris-zoom {
    position: fixed;
    inset: 0;
    z-index: 10001;

    display: none;
    place-items: center;

    padding: 20px;
    background: rgba(0,0,0,.94);
}

.qris-zoom.open {
    display: grid;
}

.qris-zoom img {
    max-width: min(90vw, 600px);
    max-height: 85dvh;
    object-fit: contain;
    background: white;
    padding: 10px;
    border-radius: 12px;
}

/* Responsif tablet dan HP */
@media (max-width: 900px) {
    .shell {
        min-height: 100dvh;
        height: auto;
        overflow: visible;
    }

    main {
        grid-template-columns: 1fr;
    }

    .visual {
        min-height: 350px;
    }
}

@media (max-width: 560px) {
    .donation-grid {
        grid-template-columns: 1fr;
    }

    .dialog {
        padding: 16px;
        max-height: 90dvh;
    }

    .header-right {
        flex-wrap: wrap;
    }

    footer {
        flex-direction: column;
    }
}

/* Menghormati pengaturan pengurangan animasi */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
    }
}



        /* =====================================================
           SIMASHTER MAINTENANCE - FINAL RESPONSIVE & MOTION FIX
           Lapisan akhir ini mengoreksi aturan CSS lama yang bertumpuk.
           ===================================================== */
        html, body {
            width: 100%;
            max-width: 100%;
            min-height: 100%;
            overflow-x: clip;
        }
        body { min-height: 100svh; }
        .shell {
            width: min(1440px, 100%);
            min-width: 0;
            min-height: 100svh;
            padding-inline: clamp(14px, 3.4vw, 48px);
        }
        header, main, footer, .brand, .header-right, .visual,
        .server-card, .terminal, .donation-grid, .dialog, .qris-card {
            min-width: 0;
            max-width: 100%;
        }
        main {
            grid-template-columns: minmax(0, .86fr) minmax(0, 1.14fr);
            gap: clamp(16px, 2.8vw, 42px);
        }
        .visual { width: 100%; }
        .visual svg { width: 100%; max-width: 100%; }
        .status-line {
            animation: maintenanceFlash .82s ease-in-out infinite;
            box-shadow: 0 0 0 rgba(239,51,64,0);
        }
        .pulse { animation: pulse .9s ease-out infinite, pulseBlink .55s steps(2, end) infinite; }
        @keyframes maintenanceFlash {
            0%, 100% { border-color: #ef334055; color: #ff858d; filter: brightness(1); }
            50% { border-color: #ff4653; color: #fff; filter: brightness(1.35); box-shadow: 0 0 18px #ef334044, inset 0 0 12px #ef334022; }
        }
        @keyframes pulseBlink { 50% { opacity: .35; } }

        /* Animasi ilustrasi: pastikan titik putar kepala sesuai posisi SVG. */
        .head-shake { transform-box: view-box; transform-origin: 412px 270px; }
        .code-scroll { transform-box: fill-box; transform-origin: center; will-change: transform; }
        .steam { transform-box: fill-box; transform-origin: center; will-change: transform, opacity; }
        .blink { animation: cigaretteEmber .55s steps(2, end) infinite; }
        @keyframes cigaretteEmber {
            0%, 100% { opacity: 1; filter: drop-shadow(0 0 2px #ff6b35); }
            50% { opacity: .35; filter: drop-shadow(0 0 9px #ff6b35); }
        }
        .coffee-btn { will-change: transform, filter; }
        .coffee-btn:hover { animation-play-state: paused; transform: translateY(-3px) scale(1.035); filter: brightness(1.12); }
        .coffee-icon { transform-origin: 50% 70%; }

        /* Satu dialog terpusat, tidak melebar dan tidak punya scroll horizontal. */
        .modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            place-items: center;
            width: 100%;
            height: 100%;
            padding: 16px;
            overflow: hidden;
            background: rgba(2, 4, 11, .88);
            backdrop-filter: blur(12px);
        }
        .modal.open { display: grid; animation: modalFade .22s ease both; }
        .dialog {
            width: min(680px, calc(100vw - 32px));
            max-width: 100%;
            max-height: calc(100dvh - 32px);
            overflow-x: hidden;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: #59657a #101521;
            padding: clamp(16px, 2.2vw, 22px);
            animation: dialogEnter .32s cubic-bezier(.2,.8,.2,1) both;
        }
        .dialog-head { position: sticky; top: 0; z-index: 2; background: #101521; padding-bottom: 10px; }
        .donation-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 14px; }
        .qris-card { padding: clamp(12px, 2vw, 17px); }
        .qris-image { width: min(100%, 230px); max-height: 42dvh; }
        .field input, .field textarea { max-width: 100%; min-width: 0; }
        .field textarea { resize: vertical; }
        .close:focus-visible, button:focus-visible, input:focus-visible, textarea:focus-visible {
            outline: 2px solid #f5b942;
            outline-offset: 3px;
        }
        button, .amount, .submit, .coffee-btn, .close {
            -webkit-tap-highlight-color: transparent;
        }
        .qris-zoom {
            position: fixed; inset: 0; z-index: 10001; display: none;
            place-items: center; padding: 20px; background: rgba(0,0,0,.94);
        }
        .qris-zoom.open { display: grid; }
        .qris-zoom img { max-width: min(90vw, 560px); max-height: 84dvh; object-fit: contain; }
        .qris-zoom-close {
            position: absolute; top: max(14px, env(safe-area-inset-top)); right: max(14px, env(safe-area-inset-right));
            width: 42px; height: 42px; border: 1px solid #ffffff44; border-radius: 12px;
            color: #fff; background: #ef3340; font-size: 25px; cursor: pointer;
            transition: transform .2s ease, filter .2s ease, box-shadow .2s ease;
        }
        .qris-zoom-close:hover { transform: rotate(90deg) scale(1.06); filter: brightness(1.15); box-shadow: 0 0 20px #ef334066; }

        @media (max-width: 900px) {
            .shell { min-height: 100svh; height: auto; padding: 16px clamp(12px, 3vw, 22px); }
            header { flex-wrap: wrap; align-items: center; }
            main { grid-template-columns: minmax(0, 1fr); padding: 22px 0; }
            .visual { min-height: clamp(300px, 58vw, 430px); }
            .visual svg { min-height: clamp(300px, 58vw, 430px); }
            .clock { display: block; }
        }
        @media (max-width: 560px) {
            .shell { padding: 12px; }
            header { gap: 12px; }
            .brand { gap: 9px; }
            .brand h1 { font-size: 13px; letter-spacing: .3px; }
            .brand-mark { width: 38px; height: 38px; }
            .header-right { width: 100%; flex-direction: row; justify-content: space-between; align-items: center; gap: 8px; }
            .clock strong { font-size: 13px; letter-spacing: .5px; }
            .clock small { font-size: 8px; }
            .coffee-btn { max-width: 68%; padding: 10px 12px; font-size: 10px; }
            h2 { font-size: clamp(32px, 9vw, 42px); }
            .server-card { grid-template-columns: minmax(0, 1fr) auto; padding: 12px; }
            .server-card strong { text-align: right; overflow-wrap: anywhere; }
            .terminal-body { max-width: 100%; }
            .visual { min-height: 280px; }
            .visual svg { min-height: 280px; }
            footer { flex-direction: column; }
            .donation-grid { grid-template-columns: minmax(0, 1fr); }
            .dialog { width: calc(100vw - 24px); max-height: calc(100dvh - 24px); padding: 14px; }
            .qris-image { width: min(190px, 70%); max-height: 30dvh; }
        }
        @media (prefers-reduced-motion: reduce) {
            /* Tetap mempertahankan indikator visual, tetapi mengurangi gerakan besar. */
            .dialog, .modal.open { animation-duration: .12s; }
            .head-shake, .code-scroll, .steam, .coffee-icon { animation-duration: 4s; }
        }



        /* =========================================================
           PATCH FINAL SIMASHTER — DESKTOP ONE-SCREEN + ANIMATIONS
           Aturan ini sengaja diletakkan paling akhir agar mengalahkan
           aturan CSS lama yang sebelumnya saling bertumpuk.
           ========================================================= */
        html, body {
            width: 100%;
            max-width: 100%;
            height: 100%;
            min-height: 0;
            margin: 0;
            overflow-x: hidden;
        }
        body { min-height: 100dvh; }
        .shell {
            width: min(1440px, 100%);
            height: 100dvh;
            min-height: 0;
            margin: 0 auto;
            padding: clamp(12px, 2.2vh, 22px) clamp(16px, 3.4vw, 48px) clamp(10px, 1.6vh, 16px);
            overflow: hidden;
            display: grid;
            grid-template-rows: auto minmax(0, 1fr) auto;
        }
        header { min-width: 0; padding-bottom: clamp(10px, 1.8vh, 18px); gap: 14px; }
        .brand, .header-right { min-width: 0; }
        .brand h1 { font-size: clamp(13px, 1.35vw, 18px); }
        .clock strong { font-size: clamp(14px, 1.6vw, 20px); }
        .coffee-btn { white-space: nowrap; }
        main {
            min-height: 0;
            min-width: 0;
            padding: clamp(12px, 2vh, 22px) 0;
            grid-template-columns: minmax(0, .86fr) minmax(0, 1.14fr);
            gap: clamp(16px, 2.8vw, 42px);
            align-items: center;
        }
        main > section:first-child { min-width: 0; }
        .status-line { animation: maintenanceFlash .82s ease-in-out infinite; }
        .pulse { animation: pulse .9s ease-out infinite, pulseBlink .55s steps(2,end) infinite; }
        @keyframes maintenanceFlash {
            0%, 100% { border-color: #ef334055; color: #ff858d; filter: brightness(1); }
            50% { border-color: #ff4653; color: #fff; filter: brightness(1.3); box-shadow: 0 0 18px #ef334044, inset 0 0 12px #ef334022; }
        }
        @keyframes pulseBlink { 50% { opacity: .35; } }
        h2 { font-size: clamp(30px, 3.55vw, 52px); line-height: 1.02; margin: clamp(12px, 1.8vh, 18px) 0 10px; }
        .lead { font-size: clamp(11px, .95vw, 13px); line-height: 1.6; margin: 0; }
        .server-card { margin-top: clamp(12px, 1.8vh, 20px); padding: 12px 14px; gap: 7px; }
        .terminal { margin-top: 12px; }
        .terminal-body { height: clamp(76px, 12vh, 104px); }
        .visual {
            width: 100%;
            height: min(62vh, 520px);
            min-height: 0;
            max-height: 100%;
        }
        .visual svg { width: 100%; height: 100%; min-height: 0; display: block; }
        .code-scroll { animation: codeMove 7s linear infinite !important; will-change: transform; }
        .head-shake { transform-box: view-box; transform-origin: 412px 270px; animation: shake .72s ease-in-out infinite !important; will-change: transform; }
        .steam { transform-box: fill-box; transform-origin: center; animation: steam 2.2s ease-in-out infinite !important; will-change: transform, opacity; }
        .blink { animation: cigaretteEmber .48s steps(2,end) infinite !important; }
        @keyframes cigaretteEmber {
            0%, 100% { opacity: 1; filter: drop-shadow(0 0 2px #ff6b35); }
            50% { opacity: .3; filter: drop-shadow(0 0 10px #ff6b35); }
        }
        @keyframes codeMove { 0% { transform: translateY(0); } 100% { transform: translateY(-95px); } }
        @keyframes steam {
            0% { opacity: 0; transform: translateY(10px) scale(.96); }
            45% { opacity: .85; }
            100% { opacity: 0; transform: translateY(-25px) scale(1.04); }
        }
        footer { min-width: 0; padding-top: 10px; font-size: 8px; }

        /* Modal donasi: backdrop tidak memiliki aksi tutup; hanya tombol X. */
        .modal {
            position: fixed; inset: 0; z-index: 9999;
            width: 100%; height: 100%;
            display: none; place-items: center;
            padding: 16px; overflow: hidden;
            background: rgba(2,4,11,.88); backdrop-filter: blur(12px);
        }
        .modal.open { display: grid; animation: modalFade .22s ease both; }
        .dialog {
            position: relative;
            width: min(720px, calc(100vw - 32px));
            max-width: 100%;
            max-height: min(88dvh, 700px);
            overflow-x: hidden; overflow-y: auto;
            overscroll-behavior: contain;
            padding: clamp(16px, 2vw, 22px);
            border: 1px solid #f5b94266; border-radius: 18px;
            background: #101521; box-shadow: 0 25px 90px #000b;
            animation: dialogEnter .32s cubic-bezier(.2,.8,.2,1) both;
        }
        .dialog-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .close, .qris-zoom-close { transition: transform .22s ease, filter .22s ease, box-shadow .22s ease, background .22s ease; }
        .close:hover, .qris-zoom-close:hover { background: #ef3340; transform: rotate(90deg) scale(1.07); box-shadow: 0 0 18px #ef334066; }
        .close:active, .qris-zoom-close:active { transform: scale(.92); }
        .amount, .submit, .coffee-btn { transition: transform .22s ease, filter .22s ease, box-shadow .22s ease, border-color .22s ease; }
        .amount:hover { transform: translateY(-3px); border-color: #f5b942; box-shadow: 0 7px 20px #f5b94226; }
        .amount:active, .submit:active { transform: scale(.96); }
        .field input, .field textarea { outline: none; transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease; }
        .field input:hover, .field textarea:hover { border-color: #8290a6; }
        .field input:focus, .field textarea:focus { border-color: #f5b942; box-shadow: 0 0 0 3px #f5b94222; transform: translateY(-1px); }
        .submit:hover { transform: translateY(-2px); filter: brightness(1.12); box-shadow: 0 10px 25px #f973163d; }
        .submit:disabled { opacity: .65; cursor: wait; transform: none; }
        button:focus-visible, input:focus-visible, textarea:focus-visible { outline: 2px solid #f5b942; outline-offset: 3px; }
        .qris-image { width: min(100%, 230px); max-height: 38dvh; object-fit: contain; }

        /* Pada layar desktop normal (termasuk tinggi 768px), satu viewport. */
        @media (min-width: 901px) {
            .shell { height: 100dvh; }
            main { grid-template-columns: minmax(0, .86fr) minmax(0, 1.14fr); }
        }
        /* Tablet/HP: konten boleh mengalir vertikal agar tetap terbaca. */
        @media (max-width: 900px) {
            html, body { height: auto; min-height: 100%; }
            body { min-height: 100dvh; }
            .shell { height: auto; min-height: 100dvh; overflow: visible; display: flex; padding: 16px; }
            header { flex-wrap: wrap; }
            main { display: grid; grid-template-columns: minmax(0,1fr); padding: 20px 0; }
            .visual { height: clamp(300px, 58vw, 430px); min-height: 300px; }
            .visual svg { min-height: 0; }
            footer { flex-direction: row; }
        }
        @media (max-width: 560px) {
            .shell { padding: 12px; }
            header { align-items: flex-start; }
            .brand h1 { font-size: 13px; }
            .header-right { width: 100%; justify-content: space-between; flex-wrap: wrap; }
            .clock strong { font-size: 13px; }
            .coffee-btn { max-width: 68%; white-space: normal; }
            h2 { font-size: clamp(32px, 9vw, 42px); }
            .donation-grid { grid-template-columns: minmax(0,1fr); }
            .dialog { width: calc(100vw - 24px); max-height: calc(100dvh - 24px); }
            footer { flex-direction: column; }
        }
        /* Prefer-reduced-motion tidak mematikan animasi ilustrasi secara total. */
        @media (prefers-reduced-motion: reduce) {
            .head-shake { animation-duration: 1.8s !important; }
            .code-scroll { animation-duration: 16s !important; }
            .steam { animation-duration: 5s !important; }
            .blink { animation-duration: 1.2s !important; }
            .status-line, .pulse, .coffee-btn, .coffee-icon { animation-duration: 2.5s !important; }
        }

    </style>
</head>
<body>
<div class="shell">
    <header>
        <div class="brand">
            <img class="brand-mark" src="{{ asset('images/logopsht.png') }}" alt="Logo PSHT">
            <div>
                <div class="eyebrow">MAINTENANCE:MODE</div>
                <h1>SISTEM INFORMASI MANAJEMEN SH TERATE</h1>
                <small>Persaudaraan Setia Hati Terate - Cabang Sleman</small>
            </div>
        </div>
        <div class="header-right">
            <div class="clock"><strong id="digitalClock">--:--:-- WIB</strong><small>WAKTU SERVER · WIB</small></div>
            <button class="coffee-btn" id="openDonation"><span class="coffee-icon">☕</span>Kirim Kopi ke Programmer</button>
        </div>
    </header>

    <main>
        <section>
            <div class="status-line"><i class="pulse"></i> SYSTEM MAINTENANCE IN PROGRESS</div>
            <h2>Mohon Maaf lur! <span class="accent">SIMASHTER</span><br>Sedang berada di proses Maintance!!</h2>
            <p class="lead">{{ $message }} Tim Support SIMASHTER sedang melakukan pemeliharaan dan peningkatan sistem. Mohon kembali beberapa saat lagi.</p>
            <div class="server-card">
                <span>SERVER NODE</span><strong>ID-SIMASHTER-CORE01</strong>
                <span>STATUS OPERASIONAL</span><strong class="server-state">MAINTENANCE / 503</strong>
                @if($endsAt)
                    <span>ESTIMASI SELESAI</span><strong>{{ \Illuminate\Support\Carbon::parse($endsAt)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</strong>
                @endif
            </div>
            <div class="terminal">
                <div class="terminal-head"><span>SIMASHTER // LIVE SYSTEM LOG</span><span class="dots"><i></i><i></i><i></i></span></div>
                <div class="terminal-body" id="terminalLog" aria-live="polite">
                    <p><span class="dim">[BOOT]</span> SIMASHTER maintenance interface initialized.</p>
                    <p><span class="dim">[CORE]</span> Preserving member and academic records.</p>
                    <p class="warn">[INFO] Maintenance window is active.</p>
                    <p><span class="dim">[SAFE]</span> Database integrity checks are protected.</p>
                </div>
            </div>
        </section>

        <section class="visual" aria-label="Ilustrasi teknisi sedang memperbaiki sistem">
            <div class="visual-label">TECHNICAL OPERATIONS // NODE 01</div>
            <svg viewBox="0 0 700 520" role="img" aria-labelledby="sceneTitle">
                <title id="sceneTitle">Ilustrasi teknisi, komputer, kopi, dan logo PSHT</title>
                <defs>
                    <linearGradient id="metal" x2="1" y2="1"><stop stop-color="#fff"/><stop offset=".5" stop-color="#8994a8"/><stop offset="1" stop-color="#303b50"/></linearGradient>
                    <linearGradient id="screen" x2="0" y2="1"><stop stop-color="#172c3d"/><stop offset="1" stop-color="#071019"/></linearGradient>
                    <filter id="glow"><feGaussianBlur stdDeviation="7" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
                    <clipPath id="screenClip"><rect x="265" y="200" width="330" height="190" rx="5"/></clipPath>
                </defs>
                <!-- Back wall logo frame: real PSHT logo asset is used rather than redrawing the emblem inaccurately. -->
                <rect x="36" y="62" width="190" height="116" rx="12" fill="#111722" stroke="url(#metal)" stroke-width="5"/>
                <rect x="45" y="71" width="172" height="98" rx="8" fill="#e9edf4"/>
                <image href="{{ asset('images/logopsht.png') }}" x="53" y="79" width="156" height="82" preserveAspectRatio="xMidYMid meet"/>
                <path d="M48 191h166" stroke="#f5b942" stroke-opacity=".45"/>
                <!-- Wall clock -->
                <circle cx="596" cy="102" r="48" fill="#101723" stroke="url(#metal)" stroke-width="5"/>
                <circle cx="596" cy="102" r="38" fill="#080d16" stroke="#69778b"/>
                @for($i=0;$i<12;$i++)
                    <line x1="596" y1="68" x2="596" y2="74" stroke="#f5b942" stroke-width="2" transform="rotate({{ $i*30 }} 596 102)"/>
                @endfor
                <path d="M596 102L596 78 M596 102L616 111" stroke="#f4f6fb" stroke-width="3" stroke-linecap="round"/>
                <path id="analogSecond" d="M596 107L596 68" stroke="#ef4653" stroke-width="1.5" transform="rotate(0 596 102)"/>
                <circle cx="596" cy="102" r="4" fill="#ef4653"/>
                <!-- monitor -->
                <rect x="250" y="185" width="360" height="220" rx="13" fill="#0b1019" stroke="#738198" stroke-width="5"/>
                <rect x="265" y="200" width="330" height="190" rx="5" fill="url(#screen)"/>
                <g clip-path="url(#screenClip)">
                    <g class="code-scroll" font-family="monospace" font-size="11">
                        @for($i=0;$i<11;$i++)
                            <text x="278" y="{{ 222+$i*19 }}" fill="{{ $i%3===0 ? '#f5b942' : '#69d7a1' }}">@if($i%3===0) // repairing module {{ $i }} @else const system_{{ $i }} = await verifyCore(); @endif</text>
                        @endfor
                    </g>
                    <path d="M265 205h330" stroke="#fff" opacity=".08"/>
                </g>
                <path d="M420 405v35m-55 5h110" stroke="#738198" stroke-width="9" stroke-linecap="round"/>
                <rect x="350" y="445" width="140" height="10" rx="5" fill="#344154"/>
                <!-- tired programmer body and head -->
                <path d="M280 480q-5-68 45-88h125q45 20 42 88" fill="#202a39" stroke="#718096" stroke-width="3"/>
                <g class="head-shake">
                    <ellipse cx="412" cy="270" rx="66" ry="75" fill="#b77e60" stroke="#e0a17c" stroke-width="3"/>
                    <path d="M350 252q5-74 67-69 55 4 62 68-35-25-63-24-34 0-66 25" fill="#22202a"/>
                    <path d="M365 270h38m20 0h38" stroke="#111722" stroke-width="7" stroke-linecap="round"/>
                    <path d="M403 270h20" stroke="#111722" stroke-width="4"/>
                    <path d="M372 300q39 22 79 0" fill="none" stroke="#704538" stroke-width="4" stroke-linecap="round"/>
                    <path d="M382 328q30 12 59 0" fill="none" stroke="#754638" stroke-width="3"/>
                </g>
                <!-- hand on head -->
                <path d="M350 285q-42-42-21-72 14-16 31 5l23 34" fill="none" stroke="#b77e60" stroke-width="19" stroke-linecap="round"/>
                <path d="M344 224l-17-20m28 18-4-27m17 34 10-22" stroke="#d79b78" stroke-width="7" stroke-linecap="round"/>
                <g class="spin" font-family="monospace" font-weight="bold" font-size="18" fill="#f5b942"><text x="470" y="190">404!</text><text x="493" y="220" fill="#ef4653">BUG?</text></g>
                <!-- table -->
                <path d="M35 475h630" stroke="#657188" stroke-width="9" stroke-linecap="round"/>
                <!-- coffee mug and steam -->
                <path d="M90 420h75v48q-37 22-75 0z" fill="#111722" stroke="#c6ceda" stroke-width="3"/>
                <path d="M165 430q38-6 27 25-6 17-27 10" fill="none" stroke="#c6ceda" stroke-width="7"/>
                <path class="steam" d="M108 410q-18-23 0-40t0-35M133 410q18-23 0-40t0-35" fill="none" stroke="#d8e0eb" stroke-width="4" stroke-linecap="round"/>
                <text x="84" y="500" fill="#f5b942" font-size="10" font-family="monospace">COFFEE.exe</text>
                <!-- ashtray and cigarette -->
                <ellipse cx="585" cy="458" rx="42" ry="13" fill="#6b7584" stroke="#c3cbd6" stroke-width="2"/>
                <path d="M550 451l62-9" stroke="#eee" stroke-width="7" stroke-linecap="round"/>
                <path class="blink" d="M612 442l10-2" stroke="#ff6b35" stroke-width="6" stroke-linecap="round" filter="url(#glow)"/>
                <path class="steam" d="M615 432q-18-22 2-38t0-32" fill="none" stroke="#aeb9c8" stroke-width="3"/>
                <text x="552" y="500" fill="#9ca8b9" font-size="10" font-family="monospace">OPS DESK</text>
                <!-- corner HUD -->
                <path d="M20 45V20h25M655 20h25v25M20 475v25h25M655 500h25v-25" fill="none" stroke="#ef4653" stroke-width="2" opacity=".8"/>
            </svg>
        </section>
    </main>

    <footer>
        <span>© {{ date('Y') }} SIMASHTER — Sistem Informasi &amp; Manajemen Persaudaraan Setia Hati Terate</span>
        <span>SECURE MAINTENANCE INTERFACE · HTTP 503</span>
    </footer>
</div>

<div class="modal" id="donationModal" role="dialog" aria-modal="true" aria-labelledby="donationTitle">
    <div class="dialog">
        <div class="dialog-head">
            <h3 id="donationTitle">☕ Kirim Kopi ke IT Programmer</h3>
            <button class="close" id="closeDonation" type="button" aria-label="Tutup">×</button>
        </div>
        <div class="donation-grid">
            <div>
                <p class="smallnote">Pilih nominal dukungan. Minimum donasi Rp 10.000.</p>
                <div class="amounts">
                    <button class="amount" type="button" data-amount="10000">Rp 10.000</button>
                    <button class="amount" type="button" data-amount="25000">Rp 25.000</button>
                    <button class="amount" type="button" data-amount="50000">Rp 50.000</button>
                    <button class="amount" type="button" data-amount="100000">Rp 100.000</button>
                </div>
                <div class="field"><label for="donationAmount">Nominal lainnya (Rupiah)</label><input id="donationAmount" type="number" min="10000" step="1000" placeholder="Minimal 10000"></div>
                <div class="field"><label for="donationMessage">Pesan untuk programmer (opsional)</label><textarea id="donationMessage" maxlength="180" placeholder="Semangat mengembangkan SIMASHTER!"></textarea></div>
                <button class="submit" id="donationConfirm" type="button">Catat Niat Dukungan</button>
                <p class="smallnote" id="donationFeedback" aria-live="polite"></p>
            </div>
            
<div class="qris-card">

    <div class="qris-mark">
        QRIS
    </div>

    @if($qrisAvailable)

        <!-- Gambar QRIS resmi milik programmer -->
        <img
            src="{{ $qrisUrl }}"
            alt="QRIS Resmi SIMASHTER"
            class="qris-image"
            id="qrisImage"
        >

        <p class="qris-note">
            Pindai QRIS menggunakan aplikasi pembayaran
            yang mendukung QRIS.
        </p>

        <p class="smallnote">
            Pastikan nama merchant dan nominal pembayaran
            sesuai sebelum mengonfirmasi transaksi.
        </p>

    @else

        <!-- Placeholder jika QRIS belum diunggah -->
        <div class="qris-placeholder">
            QRIS RESMI BELUM<br>
            DIKONFIGURASI
        </div>

        <p class="qris-note">
            QRIS resmi belum tersedia.
            Silakan kembali setelah pemilik mengunggah
            gambar QRIS merchant resminya.
        </p>

    @endif

</div>

        </div>
    </div>
</div>

<!-- Popup untuk memperbesar QRIS -->
<div class="qris-zoom" id="qrisZoom" role="dialog" aria-modal="true" aria-label="QRIS diperbesar">

    <button class="qris-zoom-close" id="closeQrisZoom" type="button" aria-label="Tutup QRIS">×</button>

    <img
        id="qrisZoomImage"
        src=""
        alt="QRIS diperbesar"
    >

</div>
<script>
(() => {
    const $ = (selector) => document.querySelector(selector);
    const modal = $('#donationModal');
    const log = $('#terminalLog');
    const amountInput = $('#donationAmount');

    // Jam digital WIB dan jarum detik analog diperbarui setiap detik.
    function updateClock() {
        const now = new Date();
        const digitalClock = $('#digitalClock');
        if (digitalClock) digitalClock.textContent = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit',
            second: '2-digit', hour12: false
        }).format(now) + ' WIB';
        const seconds = Number(new Intl.DateTimeFormat('en-US', {
            timeZone: 'Asia/Jakarta', second: '2-digit'
        }).format(now));
        const analogSecond = $('#analogSecond');
        if (analogSecond) analogSecond.setAttribute('transform', `rotate(${seconds * 6} 596 102)`);
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Terminal log menambahkan aktivitas antarmuka secara lokal.
    function addLog(message, type = '') {
        const line = document.createElement('p');
        if (type) line.className = type;
        line.textContent = `[${new Date().toLocaleTimeString('id-ID', {timeZone:'Asia/Jakarta'})}] ${message}`;
        log.appendChild(line);
        while (log.children.length > 6) log.removeChild(log.firstElementChild);
    }

    const openDonationButton = $('#openDonation');
    const closeDonationButton = $('#closeDonation');

    // Buka popup melalui tombol khusus.
    openDonationButton.addEventListener('click', () => {
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
        closeDonationButton.focus();
    });

    // HANYA tombol X yang menutup popup donasi.
    // Klik pada backdrop maupun tombol Escape sengaja tidak diberi aksi tutup.
    closeDonationButton.addEventListener('click', () => {
        modal.classList.remove('open');
        document.body.style.overflow = '';
        openDonationButton.focus();
    });

    // Klik di dalam dialog maupun backdrop tidak menutup modal.
    // Satu-satunya aksi penutupan modal donasi adalah tombol X di atas.
    $('.dialog').addEventListener('click', (event) => event.stopPropagation());
    modal.addEventListener('click', (event) => {
        if (event.target === modal) event.preventDefault();
    });

    // Popup QRIS juga hanya ditutup melalui tombol X miliknya.
    const qrisZoom = $('#qrisZoom');
    const qrisImage = $('#qrisImage');
    const qrisZoomImage = $('#qrisZoomImage');
    const closeQrisZoom = $('#closeQrisZoom');
    if (qrisImage && qrisZoom && qrisZoomImage && closeQrisZoom) {
        qrisImage.addEventListener('click', () => {
            qrisZoomImage.src = qrisImage.src;
            qrisZoom.classList.add('open');
        });
        closeQrisZoom.addEventListener('click', () => {
            qrisZoom.classList.remove('open');
            qrisZoomImage.src = '';
        });
    }

    // Tombol nominal cepat mengisi kolom nominal.
    document.querySelectorAll('[data-amount]').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('[data-amount]').forEach(item => item.classList.remove('active'));
            button.classList.add('active');
            amountInput.value = button.dataset.amount;
        });
    });

    amountInput.addEventListener('input', () => {
        document.querySelectorAll('[data-amount]').forEach(item => item.classList.remove('active'));
    });

    // Catat niat dukungan; tidak pernah menandai transfer sebagai lunas.
    $('#donationConfirm').addEventListener('click', async () => {
        const amount = Number(amountInput.value);
        const feedback = $('#donationFeedback');
        if (!Number.isInteger(amount) || amount < 10000) {
            feedback.textContent = 'Nominal minimal Rp 10.000 dan harus berupa angka bulat.';
            feedback.style.color = '#ff858d';
            return;
        }
        const button = $('#donationConfirm');
        button.disabled = true;
        button.textContent = 'Mencatat...';
        try {
            const response = await fetch(@json(route('maintenance.donation-intent')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token())
                },
                body: JSON.stringify({
                    amount,
                    message: $('#donationMessage').value
                })
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Gagal mencatat dukungan.');
            feedback.textContent = data.message;
            feedback.style.color = '#79dca9';
            addLog(`DONATION INTENT Rp ${amount.toLocaleString('id-ID')} recorded; payment UNVERIFIED.`, 'warn');
        } catch (error) {
            feedback.textContent = error.message || 'Terjadi kesalahan jaringan.';
            feedback.style.color = '#ff858d';
            addLog('Donation intent could not be recorded.', 'warn');
        } finally {
            button.disabled = false;
            button.textContent = 'Catat Niat Dukungan';
        }
    });
})();
</script>
</body>
</html>
