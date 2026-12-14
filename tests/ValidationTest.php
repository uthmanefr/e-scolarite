<?php
/**
 * Tests unitaires : validation du formulaire de demande et fonctions utilitaires.
 * Ces tests n'utilisent pas la base de données.
 */

require_once APP_DIR . '/includes/validation_demande.php';

section('Fonctions utilitaires');

test('e() échappe les caractères HTML', function () {
    assert_equals('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', e('<script>alert("x")</script>'));
});

test('date_fr() formate une date SQL', function () {
    assert_equals('05/11/2026', date_fr('2026-11-05'));
    assert_equals('05/11/2026 à 14:30', date_fr('2026-11-05 14:30:00', true));
    assert_equals('—', date_fr(null));
});

section('Validation d\'une demande');

$base = [
    'email'  => 'othmane.farhan@etu.escolarite.ma',
    'apogee' => '20230001',
    'cin'    => 'bk100001',
];
$anneeCourante = annees_universitaires()[0];

test('Une attestation de scolarité complète est valide', function () use ($base, $anneeCourante) {
    [$errors, $data] = valider_demande($base + [
        'type_document' => 'scolarite',
        'details' => ['scolarite' => ['annee_universitaire' => $anneeCourante, 'nombre_exemplaires' => '2', 'motif' => 'Bourse']],
    ]);
    assert_equals([], $errors);
    assert_equals('BK100001', $data['cin'], 'Le CIN doit être mis en majuscules');
    assert_equals('2', $data['details']['nombre_exemplaires']);
});

test('Le N° Apogée doit contenir 8 chiffres', function () use ($base, $anneeCourante) {
    [$errors] = valider_demande(['apogee' => '123'] + $base + [
        'type_document' => 'releve',
        'details' => ['releve' => ['annee_universitaire' => $anneeCourante, 'semestre' => 'S1']],
    ]);
    assert_true(count($errors) === 1 && str_contains($errors[0], 'Apogée'), 'Une erreur sur l\'Apogée est attendue');
});

test('Un email invalide est refusé', function () use ($base) {
    [$errors] = valider_demande(['email' => 'pas-un-email'] + $base + ['type_document' => '']);
    assert_contains('email', strtolower(implode(' ', $errors)));
});

test('Le type de document est obligatoire', function () use ($base) {
    [$errors] = valider_demande($base + ['type_document' => 'diplome_inconnu']);
    assert_contains('type de document', implode(' ', $errors));
});

test('Les champs obligatoires du type choisi sont contrôlés', function () use ($base) {
    [$errors] = valider_demande($base + ['type_document' => 'releve', 'details' => ['releve' => []]]);
    assert_equals(2, count($errors), 'Année et semestre manquants');
});

test('Une valeur hors liste est refusée', function () use ($base, $anneeCourante) {
    [$errors] = valider_demande($base + [
        'type_document' => 'releve',
        'details' => ['releve' => ['annee_universitaire' => $anneeCourante, 'semestre' => 'S99']],
    ]);
    assert_contains('Semestre', implode(' ', $errors));
});

test('Le nombre d\'exemplaires est limité à 5', function () use ($base, $anneeCourante) {
    [$errors] = valider_demande($base + [
        'type_document' => 'scolarite',
        'details' => ['scolarite' => ['annee_universitaire' => $anneeCourante, 'nombre_exemplaires' => '12']],
    ]);
    assert_equals(1, count($errors));
});

test('Convention : la date de fin doit suivre la date de début', function () use ($base) {
    [$errors] = valider_demande($base + [
        'type_document' => 'convention',
        'details' => ['convention' => [
            'entreprise' => 'OCP', 'ville_entreprise' => 'Casablanca', 'encadrant_entreprise' => 'M. Test',
            'email_encadrant' => 'test@ocp.ma', 'date_debut' => '2027-08-01', 'date_fin' => '2027-07-01', 'sujet' => 'Stage',
        ]],
    ]);
    assert_contains('date de fin', implode(' ', $errors));
});

test('Les champs des autres types sont ignorés', function () use ($base, $anneeCourante) {
    [$errors, $data] = valider_demande($base + [
        'type_document' => 'releve',
        'details' => [
            'releve' => ['annee_universitaire' => $anneeCourante, 'semestre' => 'S2'],
            'convention' => ['entreprise' => 'Ne doit pas apparaître'],
        ],
    ]);
    assert_equals([], $errors);
    assert_equals(['annee_universitaire', 'semestre'], array_keys($data['details']));
});
