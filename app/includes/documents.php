<?php
/**
 * Génération du document PDF correspondant à une demande
 * (attestation de scolarité, attestation de réussite, relevé de notes, convention de stage).
 */

require_once __DIR__ . '/pdf.php';

const PDF_MARGIN = 60;
const PDF_INK = [0.06, 0.11, 0.24];
const PDF_ACCENT = [0.14, 0.27, 0.84];

function document_generer_pdf(array $demande): string
{
    $pdf = new SimplePdf();
    $titre = type_label($demande['type_document']);

    document_entete($pdf, $demande, $titre);

    switch ($demande['type_document']) {
        case 'scolarite':
            document_attestation_scolarite($pdf, $demande);
            break;
        case 'reussite':
            document_attestation_reussite($pdf, $demande);
            break;
        case 'releve':
            document_releve_notes($pdf, $demande);
            break;
        case 'convention':
            document_convention($pdf, $demande);
            break;
    }

    document_pied($pdf, $demande);

    return $pdf->output($titre . ' - ' . $demande['reference']);
}

/** Nom du fichier PDF proposé au téléchargement. */
function document_nom_fichier(array $demande): string
{
    return $demande['type_document'] . '_' . $demande['apogee'] . '_' . $demande['reference'] . '.pdf';
}

/* -------------------------------------------------------------------------- */

function document_entete(SimplePdf $pdf, array $demande, string $titre): void
{
    $right = SimplePdf::WIDTH - PDF_MARGIN;

    $pdf->rect(0, 0, SimplePdf::WIDTH, 8, PDF_ACCENT);
    $pdf->setTextColor(PDF_INK);
    $pdf->text(PDF_MARGIN, 55, APP_ETABLISSEMENT, 15, true);
    $pdf->text(PDF_MARGIN, 73, 'Direction des études - Service de scolarité', 10);
    $pdf->text($right, 55, 'Tétouan, le ' . date('d/m/Y'), 10, false, 'R');
    $pdf->text($right, 73, 'Réf. : ' . $demande['reference'], 10, false, 'R');
    $pdf->line(PDF_MARGIN, 90, $right, 90);

    $pdf->setTextColor(PDF_ACCENT);
    $pdf->text(SimplePdf::WIDTH / 2, 140, mb_strtoupper($titre), 20, true, 'C');
    $pdf->setTextColor([0.1, 0.1, 0.1]);
}

function document_identite(array $d): string
{
    return sprintf(
        "%s %s, né(e) le %s, titulaire de la CIN n° %s et inscrit(e) sous le N° Apogée %s",
        $d['prenom'], mb_strtoupper($d['nom']), date_fr($d['date_naissance']), $d['cin'], $d['apogee']
    );
}

function document_attestation_scolarite(SimplePdf $pdf, array $d): void
{
    $width = SimplePdf::WIDTH - 2 * PDF_MARGIN;
    $annee = $d['details']['annee_universitaire'] ?? $d['annee_etudiant'];

    $y = $pdf->paragraph(PDF_MARGIN, 210, $width,
        'Le Directeur des études de l’' . APP_ETABLISSEMENT . ' atteste que l\'étudiant(e) :', 12);
    $y = $pdf->paragraph(PDF_MARGIN + 20, $y + 10, $width - 20, document_identite($d) . ',', 12, 1.6, true);
    $y = $pdf->paragraph(PDF_MARGIN, $y + 10, $width,
        'est régulièrement inscrit(e) en ' . $d['niveau'] . ' - ' . $d['filiere'] . ' au titre de l\'année universitaire ' . $annee . '.', 12, 1.6);

    if (!empty($d['details']['motif'])) {
        $y = $pdf->paragraph(PDF_MARGIN, $y + 10, $width, 'Motif de la demande : ' . $d['details']['motif'], 11);
    }
    $exemplaires = (int) ($d['details']['nombre_exemplaires'] ?? 1);
    $y = $pdf->paragraph(PDF_MARGIN, $y + 4, $width, 'Nombre d\'exemplaires demandés : ' . max(1, $exemplaires), 11);

    $pdf->paragraph(PDF_MARGIN, $y + 20, $width,
        'La présente attestation est délivrée à l\'intéressé(e) sur sa demande pour servir et valoir ce que de droit.', 12, 1.6);

    document_signature($pdf);
}

function document_attestation_reussite(SimplePdf $pdf, array $d): void
{
    $width = SimplePdf::WIDTH - 2 * PDF_MARGIN;

    $y = $pdf->paragraph(PDF_MARGIN, 210, $width,
        'Le Directeur des études de l’' . APP_ETABLISSEMENT . ' atteste que l\'étudiant(e) :', 12);
    $y = $pdf->paragraph(PDF_MARGIN + 20, $y + 10, $width - 20, document_identite($d) . ',', 12, 1.6, true);
    $y = $pdf->paragraph(PDF_MARGIN, $y + 10, $width, sprintf(
        'a validé avec succès le niveau « %s » de la filière %s au titre de l\'année universitaire %s.',
        $d['details']['niveau_obtenu'] ?? $d['niveau'], $d['filiere'], $d['details']['annee_universitaire'] ?? ''
    ), 12, 1.6);

    $pdf->paragraph(PDF_MARGIN, $y + 20, $width,
        'La présente attestation est délivrée à l\'intéressé(e) pour servir et valoir ce que de droit.', 12, 1.6);

    document_signature($pdf);
}

function document_releve_notes(SimplePdf $pdf, array $d): void
{
    $width = SimplePdf::WIDTH - 2 * PDF_MARGIN;
    $semestre = $d['details']['semestre'] ?? '';
    $right = SimplePdf::WIDTH - PDF_MARGIN;

    $pdf->text(PDF_MARGIN, 190, 'Étudiant(e) : ' . $d['prenom'] . ' ' . mb_strtoupper($d['nom']), 11, true);
    $pdf->text(PDF_MARGIN, 208, 'N° Apogée : ' . $d['apogee'] . '     CIN : ' . $d['cin'], 11);
    $pdf->text(PDF_MARGIN, 226, 'Filière : ' . $d['filiere'] . ' - ' . $d['niveau'], 11);
    $pdf->text(PDF_MARGIN, 244, 'Année universitaire : ' . ($d['details']['annee_universitaire'] ?? '') . '     Semestre : ' . $semestre, 11);

    $notes = etudiant_notes((int) $d['etudiant_id'], $semestre);

    $y = 280;
    $pdf->rect(PDF_MARGIN, $y, $width, 24, [0.91, 0.93, 1.0]);
    $pdf->setTextColor(PDF_INK);
    $pdf->text(PDF_MARGIN + 10, $y + 16, 'Module', 10, true);
    $pdf->text($right - 140, $y + 16, 'Note / 20', 10, true, 'R');
    $pdf->text($right - 10, $y + 16, 'Résultat', 10, true, 'R');
    $pdf->setTextColor([0.1, 0.1, 0.1]);
    $y += 24;

    if (!$notes) {
        $pdf->text(PDF_MARGIN + 10, $y + 22, 'Aucune note n\'est encore enregistrée pour ce semestre.', 11);
        $y += 40;
    } else {
        $total = 0;
        foreach ($notes as $note) {
            $valeur = (float) $note['note'];
            $total += $valeur;
            $pdf->text(PDF_MARGIN + 10, $y + 17, $note['module'], 10);
            $pdf->text($right - 140, $y + 17, number_format($valeur, 2, ',', ''), 10, false, 'R');
            $pdf->text($right - 10, $y + 17, $valeur >= 10 ? 'Validé' : 'Non validé', 10, false, 'R');
            $y += 26;
            $pdf->line(PDF_MARGIN, $y, $right, $y, 0.4, [0.85, 0.87, 0.92]);
        }
        $moyenne = $total / count($notes);
        $y += 8;
        $pdf->text(PDF_MARGIN + 10, $y + 16, 'Moyenne du semestre', 11, true);
        $pdf->text($right - 140, $y + 16, number_format($moyenne, 2, ',', '') . ' / 20', 11, true, 'R');
        $pdf->text($right - 10, $y + 16, $moyenne >= 10 ? 'Semestre validé' : 'Non validé', 11, true, 'R');
        $y += 40;
    }

    $pdf->paragraph(PDF_MARGIN, $y + 10, $width, 'Relevé délivré pour servir et valoir ce que de droit.', 11);
    document_signature($pdf);
}

function document_convention(SimplePdf $pdf, array $d): void
{
    $width = SimplePdf::WIDTH - 2 * PDF_MARGIN;
    $det = $d['details'];

    $y = $pdf->paragraph(PDF_MARGIN, 180, $width, 'Entre les soussignés :', 11, 1.5, true);
    $y = $pdf->paragraph(PDF_MARGIN + 15, $y + 2, $width - 15, 'L’' . APP_ETABLISSEMENT . ', représentée par son Directeur des études, ci-après « l\'établissement » ;', 11);
    $y = $pdf->paragraph(PDF_MARGIN + 15, $y + 2, $width - 15, sprintf(
        '%s (%s), représentée par %s (%s), ci-après « l\'entreprise » ;',
        $det['entreprise'] ?? '', $det['ville_entreprise'] ?? '', $det['encadrant_entreprise'] ?? '', $det['email_encadrant'] ?? ''
    ), 11);
    $y = $pdf->paragraph(PDF_MARGIN + 15, $y + 2, $width - 15, sprintf(
        '%s %s, étudiant(e) en %s - %s, N° Apogée %s, ci-après « le stagiaire ».',
        $d['prenom'], mb_strtoupper($d['nom']), $d['niveau'], $d['filiere'], $d['apogee']
    ), 11);

    $articles = [
        'Article 1 - Objet' => 'La présente convention règle les rapports entre les parties dans le cadre du stage portant sur : ' . ($det['sujet'] ?? '') . '.',
        'Article 2 - Durée' => 'Le stage se déroulera du ' . date_fr($det['date_debut'] ?? null) . ' au ' . date_fr($det['date_fin'] ?? null) . '.',
        'Article 3 - Encadrement' => 'Le stagiaire est suivi par ' . ($det['encadrant_entreprise'] ?? '') . ' pour l\'entreprise et par un enseignant référent de l\'établissement.',
        'Article 4 - Obligations' => 'Le stagiaire s\'engage à respecter le règlement intérieur de l\'entreprise et la confidentialité des informations dont il aura connaissance.',
        'Article 5 - Évaluation' => 'À l\'issue du stage, l\'entreprise remet une fiche d\'évaluation et le stagiaire rédige un rapport de stage.',
    ];

    $y += 10;
    foreach ($articles as $titre => $texte) {
        $y = $pdf->paragraph(PDF_MARGIN, $y + 6, $width, $titre, 11, 1.5, true);
        $y = $pdf->paragraph(PDF_MARGIN, $y, $width, $texte, 10.5, 1.5);
    }

    $y = max($y + 30, 640);
    $colonnes = ['Pour l\'établissement', 'Pour l\'entreprise', 'Le stagiaire'];
    $colWidth = $width / 3;
    foreach ($colonnes as $i => $label) {
        $pdf->text(PDF_MARGIN + $colWidth * $i + $colWidth / 2, $y, $label, 10, true, 'C');
        $pdf->line(PDF_MARGIN + $colWidth * $i + 15, $y + 60, PDF_MARGIN + $colWidth * ($i + 1) - 15, $y + 60, 0.5);
    }
}

function document_signature(SimplePdf $pdf): void
{
    $right = SimplePdf::WIDTH - PDF_MARGIN;
    $pdf->text($right, 660, 'Le Directeur des études', 11, true, 'R');
    $pdf->text($right, 676, '(cachet et signature)', 9, false, 'R');
}

function document_pied(SimplePdf $pdf, array $d): void
{
    $right = SimplePdf::WIDTH - PDF_MARGIN;
    $pdf->line(PDF_MARGIN, 780, $right, 780, 0.5);
    $pdf->setTextColor([0.45, 0.48, 0.55]);
    $pdf->text(SimplePdf::WIDTH / 2, 796, 'Document généré par la plateforme ' . APP_NAME . ' - Référence ' . $d['reference'], 8, false, 'C');
    $pdf->text(SimplePdf::WIDTH / 2, 808, APP_ETABLISSEMENT . ' - Service de scolarité', 8, false, 'C');
}
