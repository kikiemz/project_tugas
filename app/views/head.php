<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($judul ?? 'Arsip Surat') ?> — Arsip Surat SMK Negeri 1 Garut</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
tailwind.config = { darkMode:'class', theme:{ extend:{
  colors:{ primary:'#0F766E','on-primary':'#FFFFFF','primary-hover':'#00504A','soft-teal':'#CCFBF1','on-soft-teal':'#003733',surface:'#F8FAFC','on-surface':'#0F172A',card:'#FFFFFF','on-card':'#0F172A','surface-subtle':'#F1F5F9',border:'#E2E8F0','border-strong':'#CBD5E1',muted:'#64748B','status-baru-bg':'#EEF0FF','status-baru-text':'#003EA8','status-diteruskan-bg':'#FFEDE3','status-diteruskan-text':'#6E3900','status-disposisi-bg':'#F7EDFF','status-disposisi-text':'#5A00C6','status-selesai-bg':'#C5FFC8','status-selesai-text':'#005320',error:'#BA1A1A','on-error':'#FFFFFF','error-container':'#FFEDEA','on-error-container':'#690005' },
  borderRadius:{ sm:'4px',DEFAULT:'8px',md:'12px',lg:'16px',full:'9999px' },
  spacing:{ 'gutter-xs':'4px','gutter-sm':'8px','gutter-md':'16px','gutter-lg':'24px','gutter-xl':'32px',section:'40px','page-margin':'24px' },
  fontFamily:{ display:['Inter','sans-serif'],headline:['Inter','sans-serif'],title:['Inter','sans-serif'],body:['Inter','sans-serif'],label:['Inter','sans-serif'] },
  fontSize:{ 'display-lg':['36px',{lineHeight:'44px',letterSpacing:'-0.5px',fontWeight:'700'}],'display-lg-mobile':['28px',{lineHeight:'36px',letterSpacing:'-0.25px',fontWeight:'700'}],'headline-lg':['24px',{lineHeight:'32px',letterSpacing:'-0.25px',fontWeight:'700'}],'headline-md':['20px',{lineHeight:'28px',letterSpacing:'-0.15px',fontWeight:'600'}],'title-lg':['18px',{lineHeight:'26px',fontWeight:'600'}],'title-md':['16px',{lineHeight:'24px',fontWeight:'600'}],'body-md':['14px',{lineHeight:'22px'}],'body-sm':['13px',{lineHeight:'20px'}],'label-lg':['14px',{lineHeight:'20px',fontWeight:'600'}],'label-md':['12px',{lineHeight:'16px',letterSpacing:'0.1px',fontWeight:'600'}],'label-sm':['11px',{lineHeight:'14px',letterSpacing:'0.2px',fontWeight:'600'}] },
  transitionDuration:{ 'state-change':'120ms','surface-enter':'200ms','surface-exit':'150ms' },
}}};
</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('/assets/app.css')) ?>">
