<section id="api" class="py-20">
  <div class="max-w-4xl mx-auto px-4 text-center">
    <h2 class="text-3xl font-bold">API Usage</h2>
    <p class="mt-2 text-brand-dark/70">
      POST your text to the endpoint to get a profanity score from 0 to 1
    </p>

    <div class="mt-4 inline-flex items-center gap-2 px-3 py-1.5 border border-brand-dark/15 rounded-md bg-brand-light">
      <i class="fa-solid fa-link text-sm"></i>
      <code class="font-mono text-sm">https://open-censor-api-private.vercel.app/predict</code>
    </div>

    <div class="mt-8 rounded-lg border border-brand-dark/10 bg-brand-light p-5 text-left">
      <h3 class="font-medium mb-3">JavaScript example:</h3>
      <?php 
        $path = __DIR__ . '/../public/includes/code.txt';
        $code = @file_get_contents($path); 
      ?>
      <pre class="w-full font-mono text-sm bg-brand-white border border-brand-dark/10 rounded-md p-4 overflow-x-auto whitespace-pre leading-relaxed"><?= htmlspecialchars($code) ?></pre>
    </div>
  </div>
</section>