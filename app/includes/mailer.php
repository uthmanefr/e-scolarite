<?php
/**
 * Envoi d'emails (HTML + pièces jointes) avec la fonction mail() de PHP.
 * En local (Docker), les emails sont capturés par Mailpit : http://localhost:8025
 * Si l'envoi échoue, ou si MAIL_TRANSPORT = "log", l'email est enregistré dans storage/mails/.
 */

/**
 * @param array $attachments liste de ['name' => ..., 'content' => ..., 'mime' => ...]
 */
function send_mail(string $to, string $subject, string $html, array $attachments = []): bool
{
    $boundary = 'esco_' . bin2hex(random_bytes(12));
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

    $headers = [
        'MIME-Version: 1.0',
        'From: =?UTF-8?B?' . base64_encode(MAIL_FROM_NAME) . '?= <' . MAIL_FROM . '>',
        'Reply-To: ' . MAIL_FROM,
        'Content-Type: multipart/mixed; boundary="' . $boundary . '"',
        'X-Mailer: E-Scolarite',
    ];

    $body  = "--$boundary\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $body .= chunk_split(base64_encode($html)) . "\r\n";

    foreach ($attachments as $file) {
        $name = str_replace('"', '', $file['name']);
        $body .= "--$boundary\r\n";
        $body .= 'Content-Type: ' . ($file['mime'] ?? 'application/octet-stream') . '; name="' . $name . "\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= 'Content-Disposition: attachment; filename="' . $name . "\"\r\n\r\n";
        $body .= chunk_split(base64_encode($file['content'])) . "\r\n";
    }
    $body .= "--$boundary--\r\n";

    if (MAIL_TRANSPORT === 'log') {
        return mail_log($to, $encodedSubject, $headers, $body);
    }

    $sent = @mail($to, $encodedSubject, $body, implode("\r\n", $headers));
    if (!$sent) {
        mail_log($to, $encodedSubject, $headers, $body);
        error_log('[E-Scolarité] Échec d\'envoi de l\'email à ' . $to);
    }
    return $sent;
}

/** Enregistre l'email dans un fichier .eml (ouvrable avec un client mail). */
function mail_log(string $to, string $subject, array $headers, string $body): bool
{
    $dir = STORAGE_PATH . '/mails';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    $file = $dir . '/' . date('Ymd_His') . '_' . substr(md5($to . microtime()), 0, 6) . '.eml';
    $content = 'To: ' . $to . "\r\nSubject: " . $subject . "\r\n" . implode("\r\n", $headers) . "\r\n\r\n" . $body;
    return @file_put_contents($file, $content) !== false;
}

/** Gabarit HTML commun à tous les emails. */
function mail_template(string $titre, string $contenuHtml): string
{
    $app = e(APP_NAME);
    $etab = e(APP_ETABLISSEMENT);
    $url = e(APP_URL);

    return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<body style="margin:0;padding:24px;background:#f4f6fb;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e8f0;">
    <tr><td style="background:#0f1b3d;padding:20px 28px;color:#ffffff;">
      <strong style="font-size:18px;">{$app}</strong><br>
      <span style="font-size:12px;color:#aab4d4;">{$etab} · Service de scolarité</span>
    </td></tr>
    <tr><td style="padding:28px;">
      <h2 style="margin:0 0 16px;color:#0f1b3d;font-size:20px;">{$titre}</h2>
      {$contenuHtml}
      <p style="margin-top:28px;"><a href="{$url}" style="background:#2445d6;color:#ffffff;padding:10px 18px;border-radius:8px;text-decoration:none;font-weight:bold;">Accéder à mon espace</a></p>
    </td></tr>
    <tr><td style="padding:16px 28px;background:#fafbfe;font-size:12px;color:#6b7280;border-top:1px solid #e5e8f0;">
      Cet email a été envoyé automatiquement, merci de ne pas y répondre directement.
    </td></tr>
  </table>
</body>
</html>
HTML;
}
