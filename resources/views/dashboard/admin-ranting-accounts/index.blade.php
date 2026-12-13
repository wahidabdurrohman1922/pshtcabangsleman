<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Akun - SIMASHTER</title>
</head>
<body>
<style>
/* SIMASHTER - Manajemen Akun. Seluruh style di-scope agar tidak mengubah dashboard induk. */
.account-management{
    --am-bg:#191b22;--am-panel:#4b4b4b;--am-yellow:#fff000;--am-red:#f00008;
    --am-text:#f7f7f8;--am-muted:#c6c7cc;--am-line:#08090d;
    color:var(--am-text);background:var(--am-bg);padding:24px 22px 34px;
    border-radius:24px;min-height:calc(100vh - 150px);font-family:inherit;
}
.account-management *{box-sizing:border-box}
.account-management .am-top{display:flex;align-items:center;gap:16px;margin:0 0 24px}
.account-management .am-logo{width:76px;height:88px;object-fit:contain;flex:0 0 auto}
.account-management .am-brand-title{font-size:clamp(1.55rem,3vw,2.45rem);font-weight:900;line-height:1.05;margin:0;text-transform:uppercase}
.account-management .am-brand-sub{font-size:clamp(1rem,2vw,1.45rem);line-height:1.18;margin-top:3px}
.account-management .am-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:28px}
.account-management .am-stat{background:var(--am-panel);border-radius:27px;overflow:hidden;text-align:center;min-height:154px}
.account-management .am-stat-label{background:var(--am-yellow);color:#080808;font-weight:900;font-size:1.15rem;padding:7px 10px;text-transform:uppercase}
.account-management .am-stat-value{font-size:clamp(2.8rem,6vw,5rem);font-weight:800;line-height:1.35}
.account-management .am-section-title{color:var(--am-yellow);font-size:clamp(1.15rem,2.5vw,1.65rem);font-weight:900;text-transform:uppercase;margin:0 0 4px}
.account-management .am-toolbar{display:grid;grid-template-columns:minmax(180px,1fr) auto auto auto;gap:10px;margin:0 0 20px}
.account-management .am-control{height:48px;border:1px solid #62646b;border-radius:28px;background:#4b4b4b;color:#fff;padding:0 18px;font:inherit;min-width:0}
.account-management .am-control::placeholder{color:#ddd}
.account-management .am-control:focus{outline:2px solid var(--am-yellow);outline-offset:1px}
.account-management .am-pill{height:48px;border:0;border-radius:28px;background:#4b4b4b;color:#fff;padding:0 22px;font-weight:800;white-space:nowrap}
.account-management .am-add{background:var(--am-red);color:#fff}
.account-management .am-table-wrap{overflow-x:auto;border:1px solid #080808}
.account-management table{width:100%;border-collapse:collapse;min-width:720px;color:#fff}
.account-management th{background:var(--am-yellow);color:#080808;font-family:Georgia,serif;font-size:clamp(1rem,2.1vw,1.7rem);font-weight:900;text-align:center;padding:7px 9px;border:2px solid #080808;white-space:nowrap}
.account-management td{padding:12px 10px;border:2px solid #080808;background:transparent;vertical-align:middle}
.account-management tbody tr{height:47px}
.account-management .am-empty{text-align:center;color:#ddd;padding:28px}
.account-management .am-status{display:inline-block;padding:5px 13px;border-radius:30px;font-size:.78rem;font-weight:800}
.account-management .am-status.active{background:#174d2d;color:#9ff0b8}
.account-management .am-status.inactive{background:#64232d;color:#ffc0c7}
.account-management .am-action{display:inline-flex;gap:5px;align-items:center}
.account-management .am-action button{border:1px solid #777;background:#333;color:#fff;border-radius:7px;padding:6px 9px}
.account-management .am-action .danger{background:#a40008;border-color:#a40008}
.account-management .am-pagination{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:16px;color:#ddd}
.account-management .am-pagination a,.account-management .am-pagination span{color:#fff}
.account-management .am-feedback{padding:12px 16px;border-radius:10px;margin:0 0 16px}
.account-management .am-feedback.success{background:#123d27;border:1px solid #29965b;color:#c5ffda}
.account-management .am-feedback.error{background:#4d1d24;border:1px solid #b83d4d;color:#ffe0e3}
.account-management .am-feedback ul{margin:6px 0 0;padding-left:20px}
.account-management .am-modal{display:none;position:fixed;inset:0;z-index:20000;background:rgba(0,0,0,.78);align-items:center;justify-content:center;padding:18px}
.account-management .am-modal.is-open{display:flex}
.account-management .am-modal-dialog{width:min(1080px,100%);max-height:94vh;overflow:auto;background:#191b22;border:1px solid #41434b;border-radius:24px;box-shadow:0 25px 80px #000a}
.account-management .am-modal-head{display:flex;align-items:center;gap:16px;padding:22px 26px;border-bottom:3px solid #34363c;position:relative}
.account-management .am-modal-head h3{font-size:clamp(1.2rem,2.8vw,1.8rem);font-weight:900;margin:0;text-transform:uppercase}
.account-management .am-modal-head p{font-size:1rem;margin:2px 0 0;color:#ddd}
.account-management .am-modal-close{margin-left:auto;flex:0 0 auto;width:54px;height:54px;border:0;border-radius:0 20px 0 20px;background:var(--am-red);color:#fff;font-size:2rem;line-height:1}
.account-management .am-modal-body{padding:26px}
.account-management .am-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px 24px}
.account-management .am-field label{display:block;font-size:1rem;font-weight:800;margin:0 0 8px}
.account-management .am-field input,.account-management .am-field select{width:100%;height:54px;border:2px solid var(--am-yellow);border-radius:30px;background:#30333a;color:#fff;padding:0 18px;font:inherit}
.account-management .am-field select{color:#eee}
.account-management .am-field select option{background:#30333a;color:#fff}
.account-management .am-field input:focus,.account-management .am-field select:focus{outline:2px solid #fff;outline-offset:2px}
.account-management .am-password{position:relative}
.account-management .am-password input{padding-right:58px}
.account-management .am-eye{position:absolute;right:10px;top:50%;transform:translateY(-50%);background:transparent;border:0;color:#fff;font-size:1.25rem;padding:5px 10px}
.account-management .am-hint{font-size:.78rem;color:#c5c7cd;margin-top:5px}
.account-management .am-invalid{font-size:.8rem;color:#ff9da6;margin-top:5px}
.account-management .am-form-footer{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-top:26px;align-items:end}
.account-management .am-form-footer .am-field select{height:54px}
.account-management .am-submit,.account-management .am-cancel{height:54px;border-radius:8px;font-weight:900;font-size:1.05rem}
.account-management .am-submit{background:var(--am-yellow);border:2px solid var(--am-yellow);color:#080808}
.account-management .am-cancel{background:#30333a;border:2px solid var(--am-yellow);color:#fff}
.account-management .am-submit:disabled{opacity:.65;cursor:wait}
.account-management .am-toast{position:fixed;z-index:30000;right:24px;top:24px;max-width:min(420px,calc(100vw - 32px));padding:16px 20px;border-radius:12px;color:#fff;background:#176238;box-shadow:0 12px 35px #0008;font-weight:700;display:none}
.account-management .am-toast.show{display:block}
@media(max-width:760px){
 .account-management{padding:17px 13px;border-radius:16px}
 .account-management .am-logo{width:58px;height:68px}
 .account-management .am-stats{gap:7px}
 .account-management .am-stat{min-height:105px;border-radius:15px}
 .account-management .am-stat-label{font-size:.72rem;padding:7px 3px}
 .account-management .am-stat-value{font-size:2.4rem}
 .account-management .am-toolbar{grid-template-columns:1fr 1fr}
 .account-management .am-toolbar .am-search{grid-column:1/-1}
 .account-management .am-pill{padding:0 12px}
 .account-management .am-form-grid{grid-template-columns:1fr;gap:14px}
 .account-management .am-modal{padding:8px}
 .account-management .am-modal-head,.account-management .am-modal-body{padding:17px}
 .account-management .am-form-footer{grid-template-columns:1fr}
}

/* Final viewport fit: this view is rendered alone inside the dashboard iframe. */
html,body{width:100%;height:100%;margin:0!important;padding:0!important;overflow:hidden!important;background:#191b22!important}
body{font-family:Arial,Helvetica,sans-serif}
.account-management{
  width:100%;max-width:none;margin:0;min-height:100vh;height:100vh;
  padding:12px 16px 8px;border-radius:0;overflow:hidden;
  display:flex;flex-direction:column;gap:0
}
.account-management .am-top{min-height:62px;margin:0 0 10px;gap:12px;flex:0 0 auto}
.account-management .am-logo{width:52px;height:60px}
.account-management .am-brand-title{font-size:clamp(1.1rem,2vw,1.65rem);line-height:1.05}
.account-management .am-brand-sub{font-size:clamp(.75rem,1.35vw,1rem);line-height:1.12}
.account-management .am-stats{gap:10px;margin-bottom:10px;flex:0 0 auto}
.account-management .am-stat{height:92px;min-height:92px;border-radius:17px}
.account-management .am-stat-label{font-size:.9rem;padding:4px 8px}
.account-management .am-stat-value{font-size:clamp(2rem,4vw,2.8rem);line-height:1.2}
.account-management .am-section-title{font-size:clamp(.9rem,1.65vw,1.2rem);margin:0 0 5px;flex:0 0 auto}
.account-management .am-toolbar{grid-template-columns:minmax(130px,1fr) 135px 70px 70px;gap:7px;margin:0 0 8px;flex:0 0 auto}
.account-management .am-control,.account-management .am-pill{height:36px;font-size:.78rem;padding-left:12px;padding-right:12px}
.account-management .am-table-wrap{flex:1 1 auto;min-height:0;max-height:none;overflow:auto}
.account-management table{min-width:640px}
.account-management th{font-size:clamp(.78rem,1.3vw,1.05rem);padding:4px 6px}
.account-management td{font-size:.78rem;padding:4px 7px;line-height:1.2}
.account-management tbody tr{height:31px}
.account-management .am-action button{font-size:.7rem;padding:4px 6px}
.account-management .am-pagination{flex:0 0 auto;margin-top:5px;font-size:.72rem}
.account-management .am-modal{z-index:50000}
@media(max-height:650px){
 .account-management{padding:8px 12px 6px}
 .account-management .am-top{min-height:48px;margin-bottom:6px}
 .account-management .am-logo{width:42px;height:46px}
 .account-management .am-stats{margin-bottom:7px}
 .account-management .am-stat{height:76px;min-height:76px}
 .account-management .am-stat-value{font-size:2rem}
 .account-management .am-section-title{margin-bottom:3px}
 .account-management .am-control,.account-management .am-pill{height:32px}
}
@media(max-width:600px){
 .account-management{padding:8px}
 .account-management .am-toolbar{grid-template-columns:minmax(90px,1fr) 105px 54px 54px;gap:4px}
 .account-management .am-control,.account-management .am-pill{font-size:.68rem;padding-left:7px;padding-right:7px}
 .account-management .am-stats{gap:6px}
 .account-management .am-stat{height:70px;min-height:70px}
 .account-management .am-stat-label{font-size:.68rem}
 .account-management .am-stat-value{font-size:1.8rem}
}


/* PATCH RESPONSIVE FINAL - viewport iframe dan modal tanpa scrollbar halaman */
html,body{
  width:100%!important;height:100%!important;min-height:0!important;
  margin:0!important;padding:0!important;overflow:hidden!important;
  background:#191b22!important
}
.account-management{
  width:100%!important;height:100%!important;min-height:0!important;
  max-width:none!important;margin:0!important;padding:10px 14px 8px!important;
  border-radius:0!important;overflow:hidden!important;
  display:flex!important;flex-direction:column!important;
}
.account-management .am-top{
  flex:0 0 auto;min-height:52px;margin:0 0 8px!important;gap:10px
}
.account-management .am-logo{
  display:block!important;visibility:visible!important;opacity:1!important;
  width:44px!important;height:50px!important;object-fit:contain!important;
  flex:0 0 44px!important
}
.account-management .am-brand-title{font-size:clamp(1.05rem,1.8vw,1.45rem)!important;line-height:1.05}
.account-management .am-brand-sub{font-size:clamp(.7rem,1.2vw,.9rem)!important;line-height:1.12}
.account-management .am-stats{
  flex:0 0 auto;grid-template-columns:repeat(3,minmax(0,1fr));
  gap:8px!important;margin:0 0 9px!important
}
.account-management .am-stat{height:76px!important;min-height:76px!important;border-radius:15px!important}
.account-management .am-stat-label{font-size:.78rem!important;padding:4px 5px!important}
.account-management .am-stat-value{font-size:2rem!important;line-height:1.25!important}
.account-management section{min-width:0}
.account-management .am-section-title{font-size:clamp(.85rem,1.45vw,1.1rem)!important;margin:0 0 5px!important}
.account-management .am-toolbar{
  display:grid!important;
  grid-template-columns:minmax(0,1fr) 120px 62px 62px!important;
  gap:6px!important;margin:0 0 7px!important;width:100%!important
}
.account-management .am-control,.account-management .am-pill{
  min-width:0!important;width:100%!important;height:32px!important;
  padding:0 9px!important;font-size:.72rem!important;white-space:nowrap
}
.account-management .am-toolbar + div{
  display:flex!important;justify-content:flex-end!important;
  margin:0 0 7px!important
}
.account-management .am-toolbar + div .am-add{
  width:auto!important;min-width:104px!important;height:31px!important;
  padding:0 13px!important;font-size:.72rem!important
}
.account-management .am-table-wrap{
  width:100%!important;min-width:0!important;flex:1 1 auto!important;
  min-height:0!important;max-height:none!important;overflow:auto!important
}
.account-management table{width:100%!important;min-width:620px!important}
.account-management th{font-size:.88rem!important;padding:4px 5px!important}
.account-management td{font-size:.72rem!important;padding:4px 6px!important;line-height:1.2}
.account-management tbody tr{height:28px!important}
.account-management .am-empty{padding:14px!important}
.account-management .am-pagination{flex:0 0 auto!important;margin-top:5px!important;font-size:.68rem!important}

/* Modal: semua field dan tombol dibuat lebih ringkas agar muat satu layar laptop */
.account-management .am-modal{
  position:fixed!important;inset:0!important;padding:10px!important;
  overflow:hidden!important;align-items:center!important;justify-content:center!important
}
.account-management .am-modal-dialog{
  width:min(900px,100%)!important;max-height:calc(100vh - 20px)!important;
  height:auto!important;overflow:hidden!important;border-radius:18px!important;
  display:flex!important;flex-direction:column!important
}
.account-management .am-modal-head{
  flex:0 0 auto!important;padding:10px 16px!important;gap:10px!important;
  min-height:58px!important;border-bottom-width:2px!important
}
.account-management .am-modal-head h3{font-size:clamp(1rem,2vw,1.35rem)!important;line-height:1.1}
.account-management .am-modal-head p{font-size:.78rem!important;margin-top:3px!important}
.account-management .am-modal-close{
  width:42px!important;height:42px!important;font-size:1.6rem!important
}
.account-management .am-modal-body{
  flex:1 1 auto!important;min-height:0!important;overflow:hidden!important;
  padding:12px 16px!important
}
.account-management .am-form-grid{
  grid-template-columns:repeat(2,minmax(0,1fr))!important;
  gap:9px 16px!important
}
.account-management .am-field{min-width:0}
.account-management .am-field label{
  font-size:.8rem!important;margin:0 0 4px!important;line-height:1.15
}
.account-management .am-field input,.account-management .am-field select{
  height:38px!important;border-width:1.5px!important;
  padding:0 12px!important;font-size:.8rem!important
}
.account-management .am-password input{padding-right:42px!important}
.account-management .am-eye{right:5px!important;font-size:1rem!important}
.account-management .am-hint,.account-management .am-invalid{
  font-size:.65rem!important;margin-top:2px!important
}
.account-management .am-form-footer{
  grid-template-columns:1fr 1fr 1fr!important;gap:9px!important;
  margin-top:12px!important;align-items:end!important
}
.account-management .am-form-footer .am-field select,
.account-management .am-submit,.account-management .am-cancel{
  height:38px!important;font-size:.82rem!important
}
.account-management .am-toast{top:10px!important;right:10px!important;font-size:.8rem!important;padding:10px 14px!important}

@media(max-height:650px){
 .account-management{padding:6px 10px 5px!important}
 .account-management .am-top{min-height:42px!important;margin-bottom:5px!important}
 .account-management .am-logo{width:36px!important;height:40px!important;flex-basis:36px!important}
 .account-management .am-stats{margin-bottom:5px!important}
 .account-management .am-stat{height:62px!important;min-height:62px!important}
 .account-management .am-stat-value{font-size:1.65rem!important}
 .account-management .am-control,.account-management .am-pill{height:28px!important}
 .account-management .am-toolbar + div .am-add{height:27px!important}
 .account-management .am-modal-head{min-height:48px!important;padding:7px 12px!important}
 .account-management .am-modal-body{padding:8px 12px!important}
 .account-management .am-form-grid{gap:6px 12px!important}
 .account-management .am-field input,.account-management .am-field select,
 .account-management .am-form-footer .am-field select,
 .account-management .am-submit,.account-management .am-cancel{height:32px!important}
 .account-management .am-form-footer{margin-top:7px!important}
}
@media(max-width:620px){
 .account-management{padding:8px!important}
 .account-management .am-toolbar{grid-template-columns:minmax(0,1fr) 100px 52px 52px!important;gap:4px!important}
 .account-management .am-control,.account-management .am-pill{font-size:.65rem!important;padding:0 6px!important}
 .account-management .am-form-grid{grid-template-columns:1fr!important;gap:7px!important}
 .account-management .am-modal-dialog{max-height:calc(100vh - 12px)!important}
 .account-management .am-modal-body{overflow:auto!important}
 .account-management .am-form-footer{grid-template-columns:1fr!important}
}


/* FINAL FIX: fit content inside the iframe without an oversized horizontal toolbar */
html,body{width:100%!important;height:100%!important;margin:0!important;padding:0!important;overflow:hidden!important}
.account-management{
 width:100%!important;height:100%!important;min-height:0!important;max-width:100%!important;
 margin:0!important;padding:10px 12px!important;border-radius:0!important;overflow:hidden!important;
 display:flex!important;flex-direction:column!important
}
.account-management .am-top{min-height:44px!important;margin:0 0 8px!important;gap:9px!important}
.account-management .am-logo{width:38px!important;height:44px!important;flex:0 0 38px!important}
.account-management .am-brand-title{font-size:clamp(1rem,1.55vw,1.3rem)!important}
.account-management .am-brand-sub{font-size:clamp(.66rem,1vw,.82rem)!important;line-height:1.1!important}
.account-management section{min-width:0!important;width:100%!important}
.account-management .am-stats{gap:7px!important;margin:0 0 8px!important}
.account-management .am-stat{height:62px!important;min-height:62px!important;border-radius:13px!important}
.account-management .am-stat-label{font-size:.72rem!important;padding:3px 4px!important}
.account-management .am-stat-value{font-size:1.7rem!important;line-height:1.2!important}
.account-management .am-section-title{font-size:clamp(.82rem,1.25vw,1rem)!important;margin:0 0 5px!important}
.account-management .am-toolbar{
 display:grid!important;grid-template-columns:minmax(100px,1fr) 108px 54px 54px 112px!important;
 gap:5px!important;width:100%!important;max-width:100%!important;margin:0 0 8px!important
}
.account-management .am-toolbar>*{min-width:0!important;width:100%!important;height:30px!important;
 padding:0 8px!important;font-size:.68rem!important;white-space:nowrap!important}
.account-management .am-toolbar .am-search{min-width:0!important}
.account-management .am-toolbar .am-pill{display:flex!important;align-items:center!important;justify-content:center!important}
.account-management .am-toolbar .am-add{font-size:.67rem!important;padding:0 5px!important}
.account-management .am-table-wrap{
 width:100%!important;max-width:100%!important;min-width:0!important;flex:1 1 auto!important;
 min-height:0!important;max-height:none!important;overflow:auto!important
}
.account-management table{width:100%!important;min-width:0!important;table-layout:fixed!important}
.account-management th{font-size:clamp(.68rem,.95vw,.86rem)!important;padding:4px 3px!important;white-space:normal!important}
.account-management td{font-size:.68rem!important;padding:4px 5px!important;overflow-wrap:anywhere!important}
.account-management tbody tr{height:27px!important}
.account-management td small{font-size:.62rem!important}
.account-management .am-pagination{flex:0 0 auto!important;margin-top:4px!important;font-size:.65rem!important}

/* Dialog dimensions: narrower than the old wide modal; no backdrop-click close. */
.account-management .am-modal{z-index:50000!important;padding:10px!important;overflow:hidden!important}
.account-management .am-modal-dialog{
 width:min(760px,calc(100vw - 28px))!important;max-width:760px!important;
 max-height:calc(100vh - 24px)!important;overflow:auto!important;border-radius:16px!important
}
.account-management .am-modal-head{
 min-height:68px!important;padding:9px 14px!important;gap:10px!important;
 display:flex!important;align-items:center!important
}
.account-management .am-modal-logo{
 width:48px!important;height:48px!important;object-fit:contain!important;flex:0 0 48px!important
}
.account-management .am-modal-heading{min-width:0!important;flex:1 1 auto!important}
.account-management .am-modal-head h3{font-size:clamp(.95rem,1.8vw,1.25rem)!important;line-height:1.12!important}
.account-management .am-modal-head p{font-size:.72rem!important;line-height:1.2!important}
.account-management .am-modal-close{width:40px!important;height:40px!important;font-size:1.5rem!important;flex:0 0 40px!important}
.account-management .am-modal-body{padding:12px 14px!important}
.account-management .am-form-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:8px 14px!important}
.account-management .am-field{min-width:0!important}
.account-management .am-field label{font-size:.76rem!important;margin:0 0 3px!important}
.account-management .am-field input,.account-management .am-field select{
 width:100%!important;height:34px!important;min-width:0!important;padding:0 10px!important;font-size:.76rem!important
}
.account-management .am-password input{padding-right:36px!important}
.account-management .am-eye{right:4px!important;font-size:.9rem!important}
.account-management .am-hint,.account-management .am-invalid{font-size:.62rem!important;margin-top:2px!important}
.account-management .am-form-footer{
 display:grid!important;grid-template-columns:1fr 1fr!important;gap:10px!important;
 margin-top:10px!important;align-items:end!important
}
.account-management .am-form-footer .am-field select,.account-management .am-submit{
 width:100%!important;height:35px!important;font-size:.78rem!important
}
.account-management .am-toast{
 position:fixed!important;z-index:2147483000!important;top:12px!important;left:50%!important;
 right:auto!important;transform:translateX(-50%)!important;width:min(520px,calc(100vw - 36px))!important;
 padding:12px 16px!important;text-align:center!important;font-size:.82rem!important
}
.account-management .am-inline-alert{
 display:none;margin:0 0 10px;padding:10px 12px;border-radius:8px;
 background:#6f1d27;border:1px solid #ff6878;color:#fff;
 font-size:.8rem;font-weight:700;line-height:1.35
}
.account-management .am-inline-alert.show{display:block}
@media(max-height:650px){
 .account-management{padding:6px 9px!important}
 .account-management .am-top{min-height:36px!important;margin-bottom:5px!important}
 .account-management .am-logo{width:32px!important;height:36px!important;flex-basis:32px!important}
 .account-management .am-stat{height:54px!important;min-height:54px!important}
 .account-management .am-stat-value{font-size:1.45rem!important}
 .account-management .am-toolbar>*{height:27px!important}
 .account-management .am-modal-head{min-height:54px!important;padding:6px 10px!important}
 .account-management .am-modal-logo{width:38px!important;height:38px!important;flex-basis:38px!important}
 .account-management .am-modal-body{padding:8px 10px!important}
 .account-management .am-form-grid{gap:6px 10px!important}
 .account-management .am-field input,.account-management .am-field select,
 .account-management .am-form-footer .am-field select,.account-management .am-submit{height:30px!important}
 .account-management .am-form-footer{margin-top:7px!important}
}
@media(max-width:560px){
 .account-management .am-toolbar{grid-template-columns:minmax(80px,1fr) 90px 48px 48px!important}
 .account-management .am-toolbar .am-add{grid-column:1/-1;width:100%!important}
 .account-management .am-form-grid{grid-template-columns:1fr!important}
 .account-management .am-modal-dialog{max-height:calc(100vh - 12px)!important}
 .account-management .am-modal-body{overflow:visible!important}
}



/* FINAL PATCH 2026-12-07: tombol tutup workspace + KPI proporsional */
.account-management .am-top{
  display:flex!important;align-items:center!important;width:100%!important;
  min-width:0!important;gap:10px!important
}
.account-management .am-brand-copy{min-width:0!important;flex:1 1 auto!important}
.account-management .am-workspace-close,
.account-management .am-modal-close{
  display:inline-flex!important;align-items:center!important;justify-content:center!important;
  flex:0 0 42px!important;width:42px!important;height:42px!important;
  margin-left:auto!important;padding:0!important;border:1px solid #ff343b!important;
  border-radius:0 15px 0 15px!important;background:#f00008!important;color:#fff!important;
  font-family:Arial,sans-serif!important;font-size:25px!important;font-weight:500!important;
  line-height:1!important;cursor:pointer!important;
  box-shadow:0 5px 14px rgba(240,0,8,.22)!important;
  transition:transform .22s ease,background .22s ease,box-shadow .22s ease,border-radius .22s ease!important;
}
.account-management .am-workspace-close:hover,
.account-management .am-modal-close:hover{
  background:#ff252d!important;transform:rotate(90deg) scale(1.08)!important;
  border-radius:12px!important;
  box-shadow:0 0 0 4px rgba(255,30,40,.18),0 0 22px rgba(255,0,12,.62)!important
}
.account-management .am-workspace-close:active,
.account-management .am-modal-close:active{transform:scale(.92)!important}
.account-management .am-workspace-close:focus-visible,
.account-management .am-modal-close:focus-visible{outline:3px solid #fff!important;outline-offset:3px!important}
.account-management .am-stats{
  grid-template-columns:repeat(3,minmax(0,220px))!important;
  justify-content:start!important;gap:14px!important;margin-bottom:12px!important
}
.account-management .am-stat{
  width:100%!important;height:clamp(78px,8vw,96px)!important;
  min-height:clamp(78px,8vw,96px)!important;border-radius:16px!important
}
.account-management .am-stat-label{font-size:.8rem!important;padding:5px 7px!important}
.account-management .am-stat-value{font-size:clamp(1.8rem,3vw,2.35rem)!important;line-height:1.45!important}
@media(max-width:620px){
 .account-management .am-stats{grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:6px!important}
 .account-management .am-stat{height:clamp(68px,18vw,82px)!important;min-height:clamp(68px,18vw,82px)!important}
 .account-management .am-stat-label{font-size:.65rem!important}
 .account-management .am-stat-value{font-size:1.55rem!important}
 .account-management .am-workspace-close{flex-basis:36px!important;width:36px!important;height:36px!important}
}
@media(max-height:650px){
 .account-management .am-stat{height:76px!important;min-height:76px!important}
 .account-management .am-stat-value{font-size:1.9rem!important}
}

</style>

<div class="account-management" id="accountManagement">
    <header class="am-top">
        {{-- Menggunakan aset logo PSHT yang sama dengan layout utama SIMASHTER. --}}
        <img class="am-logo" src="{{ asset('images/logopsht.png') }}" alt="Logo PSHT"
             onerror="this.style.display='none'">
        <div class="am-brand-copy">
            <h1 class="am-brand-title">Manajemen Akun</h1>
            <div class="am-brand-sub">RANTING &amp; KOMISARIAT<br>PSHT Cabang Kabupaten Sleman</div>
        </div>
        <button type="button" class="am-workspace-close" id="closeAccountWorkspace" aria-label="Tutup Manajemen Akun" title="Kembali ke Dashboard">×</button>
    </header>

    @if(session('success'))
        <div class="am-feedback success" role="status">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="am-feedback error" role="alert">
            <strong>Data belum lengkap atau belum valid. Periksa kembali:</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="am-stats" aria-label="Statistik akun">
        <div class="am-stat"><div class="am-stat-label">Aktif</div><div class="am-stat-value">{{ number_format($activeAccounts,0,',','.') }}</div></div>
        <div class="am-stat"><div class="am-stat-label">Total Akun</div><div class="am-stat-value">{{ number_format($totalAccounts,0,',','.') }}</div></div>
        <div class="am-stat"><div class="am-stat-label">Non Aktif</div><div class="am-stat-value">{{ number_format($nonActiveAccounts,0,',','.') }}</div></div>
    </section>

    <section>
        <h2 class="am-section-title">Daftar Administrator Wilayah</h2>
        <form method="GET" action="{{ route('dashboard.admin-cabang.admin-ranting.index') }}" class="am-toolbar" id="accountFilters" role="search">
            <input class="am-control am-search" type="search" name="search" id="accountSearch" placeholder="Cari nama, username, email, atau nomor HP..." value="{{ request('search') }}" autocomplete="off" aria-label="Cari akun administrator">
            <select class="am-control" name="status" id="accountStatus" aria-label="Filter status">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status')==='active')>Aktif</option>
                <option value="non_active" @selected(request('status')==='non_active')>Non Aktif</option>
            </select>
            <button class="am-pill" type="button" id="resetAccountFilters" aria-label="Reset pencarian dan status">Reset</button>
            <button type="button" class="am-pill am-add" data-open-modal="createAccountModal">+ Tambah Akun</button>
        </form>

        <div class="am-table-wrap">
            <table>
                <thead><tr><th>No</th><th>Admin</th><th>Wilayah Penugasan</th><th>Kontak</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($accounts as $i => $account)
                    @php($assignment = $account->unitAssignment)
                    @php($unit = $assignment?->organizationalUnit)
                    @php($rayon = $assignment?->rayon)
                    <tr>
                        <td style="text-align:center">{{ $accounts->firstItem()+$i }}</td>
                        <td><strong>{{ $account->display_name ?? $account->name }}</strong><br><small>@ {{ $account->username }}</small></td>
                        <td>{{ $unit?->unit_name ?? 'Belum ditugaskan' }}<br><small>{{ $rayon ? 'Rayon: '.$rayon->rayon_name : ($unit ? 'Seluruh Rayon' : '-') }}</small></td>
                        <td>{{ $account->email }}<br><small>{{ $account->phone ?? '-' }}</small></td>
                        <td><span class="am-status {{ $account->status==='active'?'active':'inactive' }}">{{ $account->status==='active'?'Aktif':'Non Aktif' }}</span></td>
                        <td><div class="am-action">
                            <button type="button" data-open-modal="editAccount{{ $account->id }}" aria-label="Edit akun">Edit</button>
                            <form method="POST" action="{{ route('dashboard.admin-cabang.admin-ranting.status',$account->id) }}">@csrf @method('PATCH')
                                <button type="submit" onclick="return confirm('Ubah status akun ini?')">Status</button>
                            </form>
                            <form method="POST" action="{{ route('dashboard.admin-cabang.admin-ranting.destroy',$account->id) }}">@csrf @method('DELETE')
                                <button type="submit" class="danger" onclick="return confirm('Yakin menghapus akun Admin Ranting ini?')">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="am-empty">Belum ada akun administrator wilayah.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($accounts->hasPages())
            <div class="am-pagination"><small>Menampilkan {{ $accounts->firstItem() }}–{{ $accounts->lastItem() }} dari {{ $accounts->total() }} akun</small>{{ $accounts->links() }}</div>
        @endif
    </section>

    {{-- Modal tambah akun: custom modal agar tampilannya tidak bergantung pada Bootstrap/global modal. --}}
    <div class="am-modal" id="createAccountModal" aria-hidden="true">
        <div class="am-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="createModalTitle">
            <div class="am-modal-head">
                <img class="am-modal-logo" src="{{ asset('images/kepyar.png') }}" alt="Logo PSHT" onerror="this.style.display='none'">
                <div class="am-modal-heading"><h3 id="createModalTitle">Tambah Akun Administrator Wilayah</h3><p>Satu jenis akun untuk Ranting maupun Komisariat</p></div>
                <button type="button" class="am-modal-close" data-close-modal aria-label="Tutup">×</button>
            </div>
            <form method="POST" action="{{ route('dashboard.admin-cabang.admin-ranting.store') }}" data-account-form novalidate>
                @csrf<input type="hidden" name="_form" value="create">
                <div class="am-modal-body">
                    <div class="am-inline-alert" id="createFormAlert" role="alert" aria-live="assertive"></div>
                    <div class="am-form-grid">
                        <div class="am-field"><label>Nama Lengkap Admin *</label><input name="name" required maxlength="255" value="{{ old('_form')==='create'?old('name'):'' }}" autocomplete="name"></div>
                        <div class="am-field"><label>Username *</label><input name="username" required maxlength="80" pattern="[A-Za-z0-9_-]+" value="{{ old('_form')==='create'?old('username'):'' }}" autocomplete="username"></div>
                        <div class="am-field"><label>Email *</label><input type="email" name="email" required value="{{ old('_form')==='create'?old('email'):'' }}" autocomplete="email"></div>
                        <div class="am-field"><label>Nomor HP / WA</label><input name="phone" value="{{ old('_form')==='create'?old('phone'):'' }}" autocomplete="tel"></div>
                        <div class="am-field"><label>Password *</label><div class="am-password"><input type="password" name="password" required minlength="8" autocomplete="new-password"><button type="button" class="am-eye" data-toggle-password aria-label="Tampilkan password">◉</button></div><div class="am-hint">Minimal 8 karakter.</div></div>
                        <div class="am-field"><label>Konfirmasi Password *</label><div class="am-password"><input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"><button type="button" class="am-eye" data-toggle-password aria-label="Tampilkan password">◉</button></div></div>
                        <div class="am-field"><label>Wilayah Penugasan *</label><select name="organizational_unit_id" id="createUnit" data-rayon-target="createRayon" required><option value="">Pilih Ranting / Komisariat</option>@foreach($units as $u)<option value="{{ $u->id }}" @selected(old('_form')==='create' && old('organizational_unit_id')==$u->id)>{{ $u->unit_name }} · {{ $u->unit_type==='KOMISARIAT'?'Komisariat':'Ranting' }}</option>@endforeach</select></div>
                        <div class="am-field"><label>Rayon (Opsional)</label><select name="rayon_id" id="createRayon"><option value="">Seluruh wilayah Ranting</option>@foreach($units as $u)@foreach($u->rayons as $r)<option value="{{ $r->id }}" data-unit="{{ $u->id }}" @selected(old('_form')==='create' && old('rayon_id')==$r->id)>{{ $r->rayon_name }}</option>@endforeach @endforeach</select><div class="am-hint">Kosongkan untuk memberikan akses ke seluruh Rayon.</div></div>
                    </div>
                    <div class="am-form-footer">
                        <div class="am-field"><label>Status Akun *</label><select name="status" required><option value="active" @selected(old('status','active')==='active')>Aktif</option><option value="inactive" @selected(old('status')==='inactive')>Nonaktif</option></select></div>
                        <button type="submit" class="am-submit">Simpan Akun</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal edit akun --}}
    @foreach($accounts as $account)
        @php($assignment = $account->unitAssignment)
        @php($unit = $assignment?->organizationalUnit)
        @php($rayon = $assignment?->rayon)
        <div class="am-modal" id="editAccount{{ $account->id }}" aria-hidden="true">
            <div class="am-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="editTitle{{ $account->id }}">
                <div class="am-modal-head"><div><h3 id="editTitle{{ $account->id }}">Edit Akun Administrator Wilayah</h3><p>Perbarui identitas dan batas akses administrator</p></div><button type="button" class="am-modal-close" data-close-modal>×</button></div>
                <form method="POST" action="{{ route('dashboard.admin-cabang.admin-ranting.update',$account->id) }}" data-account-form novalidate>
                    @csrf @method('PUT')<input type="hidden" name="_form" value="edit"><input type="hidden" name="_account_id" value="{{ $account->id }}">
                    <div class="am-modal-body">
                        <div class="am-form-grid">
                            <div class="am-field"><label>Nama Lengkap Admin *</label><input name="name" required value="{{ $account->name }}"></div>
                            <div class="am-field"><label>Username *</label><input name="username" required value="{{ $account->username }}"></div>
                            <div class="am-field"><label>Email *</label><input type="email" name="email" required value="{{ $account->email }}"></div>
                            <div class="am-field"><label>Nomor HP / WA</label><input name="phone" value="{{ $account->phone }}"></div>
                            <div class="am-field"><label>Password Baru</label><input type="password" name="password" minlength="8" autocomplete="new-password"><div class="am-hint">Kosongkan jika tidak ingin mengubah password.</div></div>
                            <div class="am-field"><label>Konfirmasi Password Baru</label><input type="password" name="password_confirmation" minlength="8" autocomplete="new-password"></div>
                            <div class="am-field"><label>Wilayah Penugasan *</label><select name="organizational_unit_id" data-rayon-target="editRayon{{ $account->id }}" required><option value="">Pilih Ranting / Komisariat</option>@foreach($units as $u)<option value="{{ $u->id }}" @selected($unit?->id==$u->id)>{{ $u->unit_name }} · {{ $u->unit_type==='KOMISARIAT'?'Komisariat':'Ranting' }}</option>@endforeach</select></div>
                            <div class="am-field"><label>Rayon (Opsional)</label><select name="rayon_id" id="editRayon{{ $account->id }}"><option value="">Seluruh wilayah Ranting</option>@foreach($units as $u)@foreach($u->rayons as $r)<option value="{{ $r->id }}" data-unit="{{ $u->id }}" @selected($rayon?->id==$r->id)>{{ $r->rayon_name }}</option>@endforeach @endforeach</select></div>
                        </div>
                        <div class="am-form-footer">
                            <div class="am-field"><label>Status Akun *</label><select name="status" required><option value="active" @selected($account->status==='active')>Aktif</option><option value="inactive" @selected($account->status!=='active')>Nonaktif</option></select></div>
                            <button type="submit" class="am-submit">Simpan Perubahan</button>
                            <button type="button" class="am-cancel" data-close-modal>Batal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
    <div class="am-toast" id="accountToast" role="status" aria-live="polite"></div>
</div>

<script>
(function(){
    const root = document.getElementById('accountManagement');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    function openModal(id){
        const modal = document.getElementById(id);
        if(!modal) return;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden','false');
        document.body.style.overflow='hidden';
        const first = modal.querySelector('input:not([type=hidden]),select');
        if(first) setTimeout(()=>first.focus(),80);
    }
    function closeModal(modal){
        if(!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden','true');
        if(!root.querySelector('.am-modal.is-open')) document.body.style.overflow='';
    }
    // Filter berjalan otomatis: pencarian diberi jeda singkat agar tidak mengirim request setiap ketukan.
    const filterForm = root.querySelector('#accountFilters');
    const searchInput = root.querySelector('#accountSearch');
    const statusSelect = root.querySelector('#accountStatus');
    const resetFiltersButton = root.querySelector('#resetAccountFilters');
    let searchTimer = null;

    function updateResetButton(){
        if(!resetFiltersButton) return;
        const hasFilter = Boolean((searchInput?.value || '').trim() || statusSelect?.value);
        resetFiltersButton.disabled = !hasFilter;
        resetFiltersButton.setAttribute('aria-disabled', String(!hasFilter));
        resetFiltersButton.title = hasFilter ? 'Hapus semua filter' : 'Tidak ada filter yang perlu direset';
    }
    function submitFilters(){
        if(!filterForm) return;
        if(searchTimer) clearTimeout(searchTimer);
        filterForm.requestSubmit();
    }
    searchInput?.addEventListener('input',()=>{
        updateResetButton();
        if(searchTimer) clearTimeout(searchTimer);
        searchTimer=setTimeout(submitFilters,350);
    });
    statusSelect?.addEventListener('change',()=>{
        updateResetButton();
        submitFilters();
    });
    resetFiltersButton?.addEventListener('click',()=>{
        if(resetFiltersButton.disabled) return;
        if(searchTimer) clearTimeout(searchTimer);
        if(searchInput) searchInput.value='';
        if(statusSelect) statusSelect.value='';
        updateResetButton();
        filterForm?.requestSubmit();
    });
    updateResetButton();

    // Tombol X pada header menutup popup workspace induk (iframe) secara eksplisit.
    const closeWorkspaceButton = root.querySelector('#closeAccountWorkspace');
    closeWorkspaceButton?.addEventListener('click', () => {
        try {
            const parentClose = window.parent?.document?.getElementById('closeWorkspaceModal');
            if (parentClose) { parentClose.click(); return; }
        } catch (error) { /* parent berbeda origin: gunakan fallback navigasi */ }
        if (window.history.length > 1) window.history.back();
    });

    root.querySelectorAll('[data-open-modal]').forEach(btn=>btn.addEventListener('click',()=>openModal(btn.dataset.openModal)));
    root.querySelectorAll('[data-close-modal]').forEach(btn=>btn.addEventListener('click',()=>closeModal(btn.closest('.am-modal'))));
    // Modal hanya dapat ditutup melalui tombol X; klik area gelap atau tombol Escape tidak menutupnya.

    root.querySelectorAll('[data-rayon-target]').forEach(unitSelect=>{
        const rayonSelect=document.getElementById(unitSelect.dataset.rayonTarget);
        if(!rayonSelect) return;
        const sync=()=>{
            const unitId=unitSelect.value;
            Array.from(rayonSelect.options).forEach(option=>{
                if(!option.value){option.hidden=false;return;}
                option.hidden=option.dataset.unit!==unitId;
            });
            const selected=rayonSelect.selectedOptions[0];
            if(selected && selected.value && selected.dataset.unit!==unitId) rayonSelect.value='';
            rayonSelect.disabled=!unitId;
        };
        unitSelect.addEventListener('change',sync);sync();
    });

    root.querySelectorAll('[data-toggle-password]').forEach(btn=>btn.addEventListener('click',()=>{
        const input=btn.parentElement.querySelector('input');
        if(!input) return;
        input.type=input.type==='password'?'text':'password';
        btn.textContent=input.type==='password'?'◉':'⊘';
    }));

    root.querySelectorAll('[data-account-form]').forEach(form=>form.addEventListener('submit',e=>{
        const invalid = Array.from(form.querySelectorAll('input,select')).find(field =>
            field.required && !String(field.value || '').trim()
            || (field.type === 'email' && field.value && !field.validity.valid)
            || (field.minLength > 0 && field.value && field.value.length < field.minLength)
            || (field.pattern && field.value && !field.validity.valid)
        );
        const password=form.querySelector('[name=password]');
        const confirmation=form.querySelector('[name=password_confirmation]');
        if(invalid){
            e.preventDefault();
            showFormAlert(form, 'Data belum lengkap atau format isian belum benar. Periksa kolom yang wajib diisi.');
            invalid.focus();
            invalid.setAttribute('aria-invalid','true');
            return;
        }
        if(password && confirmation && password.value!==confirmation.value){
            e.preventDefault();
            showFormAlert(form, 'Konfirmasi password tidak sama. Pastikan kedua password yang dimasukkan identik.');
            confirmation.focus();
            confirmation.setAttribute('aria-invalid','true');
            return;
        }
        const submit=form.querySelector('button[type=submit]');
        if(submit){submit.disabled=true;submit.textContent='Menyimpan...';}
    }));

    function showFormAlert(form,message){
        const modal=form.closest('.am-modal');
        const alert=modal?.querySelector('.am-inline-alert');
        if(alert){
            alert.textContent=message;
            alert.classList.add('show');
            alert.scrollIntoView({block:'nearest',behavior:'smooth'});
        }else{
            showToast(message,true);
        }
    }
    function showToast(message,isError){
        const toast=document.getElementById('accountToast');
        if(!toast) return;
        toast.textContent=message;
        toast.style.background=isError?'#8b1f2b':'#176238';
        toast.classList.add('show');
        clearTimeout(window.__simashterAccountToastTimer);
        window.__simashterAccountToastTimer=setTimeout(()=>toast.classList.remove('show'),5000);
    }

    // Buka kembali modal yang relevan setelah redirect validasi Laravel.
    @if($errors->any() && old('_form') === 'create')
        openModal('createAccountModal');
        showFormAlert(document.querySelector('#createAccountModal form'), @json($errors->first()));
    @elseif($errors->any() && old('_form') === 'edit' && old('_account_id'))
        openModal('editAccount{{ old('_account_id') }}');
    @endif

    @if(session('success'))
        showToast(@json(session('success')),false);
    @endif
})();
</script>
</body>
</html>
