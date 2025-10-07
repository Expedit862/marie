<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../lib/fpdf/fpdf.php';

// 🔎 Vérifier paramètres GET
$type = $_GET['type'] ?? null;
$id   = $_GET['id'] ?? null;

if (!$type || !$id) {
    die("❌ Paramètres manquants. Impossible de générer l'acte.");
}

// ✅ Sélection de la table selon le type
switch ($type) {
    case 'naissance':
        $sql = "SELECT * FROM naissance WHERE id_naissance = ?";
        $titre = "ACTE DE NAISSANCE";
        break;
    case 'mariage':
        $sql = "SELECT * FROM mariage WHERE id_mariage = ?";
        $titre = "ACTE DE MARIAGE";
        break;
    case 'deces':
        $sql = "SELECT * FROM deces WHERE id_deces = ?";
        $titre = "ACTE DE DÉCÈS";
        break;
    default:
        die("❌ Type d'acte inconnu.");
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $acte = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$acte) {
        die("❌ Acte introuvable pour l'ID : $id");
    }
} catch (PDOException $e) {
    die("❌ Erreur BDD : " . $e->getMessage());
}

// 📄 Génération du PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Titre
$pdf->Cell(0, 10, utf8_decode($titre), 0, 1, 'C');
$pdf->Ln(10);

// Affichage des informations de l'acte
$pdf->SetFont('Arial', '', 12);
foreach ($acte as $champ => $valeur) {
    $pdf->Cell(50, 10, utf8_decode(strtoupper($champ)) . " :", 0, 0);
    $pdf->Cell(0, 10, utf8_decode($valeur ?? '-'), 0, 1);
}

$pdf->Output();
