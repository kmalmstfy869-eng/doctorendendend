<?php
    $seoRaw = fn (string $key): string => trim(html_entity_decode($__env->yieldContent($key), ENT_QUOTES, 'UTF-8'));
    $seoPath = request()->path() === '/' ? '' : request()->path();
    $seoTitle = $seoRaw('title') ?: config('app.name');
    $seoDesc = $seoRaw('meta_description') ?: trans('seo.home_desc', ['app' => config('app.name')], 'ar');
    $seoCanonical = $seoRaw('canonical') ?: rtrim((string) config('app.url'), '/') . '/' . ltrim($seoPath, '/');
    $seoRobots = $seoRaw('robots');
    $seoImage = asset('logo/og-binatabib.jpg');
?>
<meta name="description" content="<?php echo e($seoDesc); ?>">
<link rel="canonical" href="<?php echo e($seoCanonical); ?>">
<?php if($seoRobots !== ''): ?>
<meta name="robots" content="<?php echo e($seoRobots); ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?php echo e(config('app.name')); ?>">
<meta property="og:locale" content="ar_AR">
<meta property="og:title" content="<?php echo e($seoTitle); ?>">
<meta property="og:description" content="<?php echo e($seoDesc); ?>">
<meta property="og:url" content="<?php echo e($seoCanonical); ?>">
<meta property="og:image" content="<?php echo e($seoImage); ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?php echo e(config('app.name')); ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo e($seoTitle); ?>">
<meta name="twitter:description" content="<?php echo e($seoDesc); ?>">
<meta name="twitter:image" content="<?php echo e($seoImage); ?>">
<meta name="twitter:image:alt" content="<?php echo e(config('app.name')); ?>">
<?php echo $__env->yieldPushContent('jsonld'); ?><?php /**PATH C:\Users\DELL\Desktop\end\resources\views/home/layout/_seo.blade.php ENDPATH**/ ?>