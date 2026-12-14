<?php
/**
 * Notifications envoyées aux étudiants par email.
 */

require_once __DIR__ . '/mailer.php';

/** Confirmation juste après l'envoi d'une demande. */
function notifier_confirmation_demande(array $demande): bool
{
    $contenu = '<p>Bonjour ' . e($demande['prenom']) . ',</p>'
        . '<p>Nous avons bien reçu votre demande de <strong>' . e(type_label($demande['type_document'])) . '</strong>.</p>'
        . '<p>Référence : <strong>' . e($demande['reference']) . '</strong><br>'
        . 'Date : ' . e(date_fr($demande['created_at'], true)) . '</p>'
        . '<p>Vous recevrez un nouvel email dès que le service de scolarité aura traité votre demande.</p>';

    return send_mail(
        $demande['email'],
        'Demande reçue - ' . $demande['reference'],
        mail_template('Votre demande a bien été enregistrée', $contenu)
    );
}

/** Demande acceptée : le document PDF est joint à l'email. */
function notifier_demande_acceptee(array $demande, string $pdf, string $nomFichier): bool
{
    $contenu = '<p>Bonjour ' . e($demande['prenom']) . ',</p>'
        . '<p>Votre demande <strong>' . e($demande['reference']) . '</strong> (' . e(type_label($demande['type_document'])) . ') a été <strong style="color:#0f9d6b;">acceptée</strong>.</p>'
        . '<p>Vous trouverez le document en pièce jointe de cet email.</p>';

    return send_mail(
        $demande['email'],
        'Document disponible - ' . $demande['reference'],
        mail_template('Votre document est prêt', $contenu),
        [['name' => $nomFichier, 'content' => $pdf, 'mime' => 'application/pdf']]
    );
}

/** Demande refusée : la raison est indiquée à l'étudiant. */
function notifier_demande_refusee(array $demande): bool
{
    $contenu = '<p>Bonjour ' . e($demande['prenom']) . ',</p>'
        . '<p>Votre demande <strong>' . e($demande['reference']) . '</strong> (' . e(type_label($demande['type_document'])) . ') a été <strong style="color:#d23b3b;">refusée</strong>.</p>'
        . '<p style="background:#fdeaea;border-left:3px solid #d23b3b;padding:10px 14px;"><strong>Raison :</strong> ' . nl2br(e($demande['motif_refus'])) . '</p>'
        . '<p>Si vous pensez qu\'il s\'agit d\'une erreur, vous pouvez déposer une réclamation depuis votre espace étudiant.</p>';

    return send_mail(
        $demande['email'],
        'Demande refusée - ' . $demande['reference'],
        mail_template('Votre demande a été refusée', $contenu)
    );
}

/** Réponse de l'administration à une réclamation. */
function notifier_reponse_reclamation(array $reclamation): bool
{
    $contenu = '<p>Bonjour ' . e($reclamation['prenom']) . ',</p>'
        . '<p>Le service de scolarité a répondu à votre réclamation'
        . ($reclamation['reference'] ? ' concernant la demande <strong>' . e($reclamation['reference']) . '</strong>' : '') . ' :</p>'
        . '<p style="background:#e3f7ef;border-left:3px solid #0f9d6b;padding:10px 14px;">' . nl2br(e($reclamation['reponse'])) . '</p>';

    return send_mail(
        $reclamation['email'],
        'Réponse à votre réclamation',
        mail_template('Réponse à votre réclamation', $contenu)
    );
}
