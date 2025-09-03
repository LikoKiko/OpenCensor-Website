<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>OpenCensor</title>
  <link rel="icon" href="/public/thicc.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Montserrat', 'sans-serif'],
          },
          colors: {
            brand: {
              yellow: '#FFB900',
              dark: '#1a1a2e',
              white: '#ffffff',
              light: '#f8f9fa',
            }
          }
        }
      }
    };
  </script>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;800&display=swap" rel="stylesheet">
</head>

<body class="bg-brand-white text-brand-dark antialiased selection:bg-brand-yellow selection:text-brand-dark font-sans">
  <?php 
    include __DIR__ . '/components/hero.php'; 
    include __DIR__ . '/components/demo.php'; 
    include __DIR__ . '/components/usage.php'; 
    include __DIR__ . '/components/footer.php'; 
  ?>
</body>
</html>