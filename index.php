<?php
//Ambil data dari API Bank Negara Malaysia
$url = "https://api.bnm.gov.my/public/base-rate";
$json = file_get_contents($url, false, stream_context_create([
    "http" => [
        "method" => "GET",
        "header" => "Accept: application/vnd.BNM.API.v1+json"
    ]
]));

$data = json_decode($json, true);

$BankM = [
    "Malayan Banking Berhad",
    "CIMB Bank Berhad",
    "Bank Simpanan Nasional"
];

$banks = [];
foreach ($data["data"] as $bank) {
    if (in_array($bank["bank_name"], $BankM)) {
        $banks[] = [
            "name"      => $bank["bank_name"],
            "base_rate" => number_format($bank["base_rate"], 2) . "%",
            "blr"       => number_format($bank["base_lending_rate"] ?? $bank["base_financing_rate"], 2) . "%",
            "ielr"      => number_format($bank["indicative_eff_lending_rate"], 2) . "%"
        ];
    }
}

$effective_date = date("d/m/Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Kadar Pinjaman Asas</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
/* Base */
body {
    font-family: 'Poppins', sans-serif;
    background: #F9F8F6;
    color: #333;
    padding: 30px;
    margin: 0;
}

h1 {
    text-align: center;
    color: #5B4636;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 5px;
}

.date-info {
    text-align: center;
    font-size: 14px;
    color: #7A6654;
    margin-bottom: 30px;
}

/* Dashboard layout */
.dashboard {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

/* Bank box */
.bank-box {
    background: #EFE9E3;
    border-radius: 12px;
    padding: 15px 20px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.bank-box:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.bank-box h2 {
    font-size: 18px;
    font-weight: 600;
    color: #5B4636;
    margin-bottom: 12px;
}

/* Rate container */
.rate-box {
    display: flex;
    justify-content: space-between;
    padding: 10px 12px;
    margin-bottom: 10px;
    border-radius: 8px;
    background: #C9B59C;
    color: #fff;
    font-weight: 600;
    transition: background 0.3s;
}

.rate-box:hover {
    background: #D9CFC7;
}

.label {
    font-size: 13px;
    color: #FFF8F2;
}

.value {
    font-size: 16px;
    font-weight: 600;
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>

<h1>Kadar Pinjaman Asas Pembiayaan Perumahan</h1>
<div class="date-info">Tarikh Kemas Kini: <b><?= $effective_date ?></b></div>

<div class="dashboard">
    <?php foreach ($banks as $b): ?>
        <div class="bank-box">
            <h2><?= $b["name"] ?></h2>
            <div class="rate-box">
                <span class="label">Base Rate (BR)</span>
                <span class="value"><?= $b["base_rate"] ?></span>
            </div>
            <div class="rate-box">
                <span class="label">BLR/BFR</span>
                <span class="value"><?= $b["blr"] ?></span>
            </div>
            <div class="rate-box">
                <span class="label">Indicative Rate</span>
                <span class="value"><?= $b["ielr"] ?></span>
            </div>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
