<?php
declare(strict_types=1);
?>
<article class="page page-about">
  <h1>About this tutorial</h1>
  <p>This tiny site is intentionally simple so the CI/CD flow is easy to show on-screen while you record. No frameworks, no build step — plain PHP and CSS.</p>

  <h2>Hosting topology (example)</h2>
  <ol>
    <li>Bare metal machine runs nginx as a reverse proxy and stores TLS certs & security headers (CSP etc.).</li>
    <li>VMs host the PHP app under <code>/srv/tutcicd.*.bosnic.net</code>.</li>
    <li>Each VM has a lightweight webhook endpoint that pulls the repository on <code>dev</code>.</li>
  </ol>
</article>
