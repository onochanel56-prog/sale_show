<?php
// ------------------------
// 1. ตั้งค่า API
// ------------------------
$url = "http://lth.com.la/grownlthapi/v1/index.php";
$token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpZCI6MjkyLCJ1c2VyTmFtZSI6ImFwaSIsImNvbXBhbnlJRCI6IidMVEgnIiwiZXhwIjoxNzk5OTUzMDE0fQ.fOU72uNHScOE_BG4JVz3_2GgRWArWPN8CriIpOuEFYk";

// ------------------------
// 2. ดึงค่าจาก form (optional) เพื่อกรองวันที่ / เลขใบเสร็จ
// ------------------------
$fromDate = $_GET['fromDate'] ?? '';
$toDate = $_GET['toDate'] ?? '';
$invoiceNo = $_GET['invoiceNo'] ?? '';

// ------------------------
// 3. เตรียม body ของ request
// ------------------------
$data = [
    "action" => "getSell",
    "dataSaveArr" => [
        "fromDate" => $fromDate,
        "toDate" => $toDate,
        "invoiceNo" => $invoiceNo
    ]
];

// ------------------------
// 4. เรียก API ด้วย cURL
// ------------------------
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: $token",
    "Authorizationgrown: $token",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

// ------------------------
// 5. แปลง JSON เป็น array
// ------------------------
$result = json_decode($response, true);

// ------------------------
// 6. ตั้ง $sales ให้ตรงกับ array invoice จริง
// ------------------------
$sales = $result['datas'] ?? [];

// ------------------------
// 7. ฟิลด์ที่จะเอามาแสดง
// ------------------------
$fields = ["InvoiceNo","SaleMan","CustomerName","Phone","InvoiceDate",
           "BrandID","ItemTypeID","ItemCode","ModelID","ColorID",
           "PhoneIMEI","PhoneIMEI2","PhoneIMEI3","Price","Discount",
           "DiscountType","QtyOrder","NetPrice","VATAmount","TotalPrice",
           "LocationID","RedeemPoint"];

// ------------------------
// 8. รวมค่า NetPrice และ TotalPrice
// ------------------------
$totalNetPrice = 0;
$totalTotalPrice = 0;
foreach($sales as $sale){
    $totalNetPrice += floatval($sale['NetPrice'] ?? 0);
    $totalTotalPrice += floatval($sale['TotalPrice'] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Table</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #eee; }
        td { white-space: nowrap; }
        div.table-container { overflow-x: auto; max-width: 100%; }
        form { margin-bottom: 15px; }
        input { padding: 4px; margin-right: 5px; }
        button { padding: 5px 10px; }
        tfoot td { font-weight: bold; background-color: #f3f3f3; }
    </style>
</head>
<body>
    <h2>Sales Data</h2>

    <!-- Form กรองข้อมูล -->
    <form method="get">
        From Date: <input type="date" name="fromDate" value="<?= htmlspecialchars($fromDate) ?>">
        To Date: <input type="date" name="toDate" value="<?= htmlspecialchars($toDate) ?>">
        Invoice No: <input type="text" name="invoiceNo" value="<?= htmlspecialchars($invoiceNo) ?>">
        <button type="submit">Search</button>
    </form>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <?php foreach($fields as $field): ?>
                        <th><?= htmlspecialchars($field) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($sales)): ?>
                    <?php foreach($sales as $sale): ?>
                        <tr>
                            <?php foreach($fields as $field): ?>
                                <td><?= htmlspecialchars($sale[$field] ?? '') ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="<?= count($fields) ?>">No data found</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if(!empty($sales)): ?>
            <tfoot>
                <tr>
                    <td colspan="17" style="text-align:right;">Total:</td>
                    <td><?= $totalNetPrice ?></td>
                    <td></td>
                    <td><?= $totalTotalPrice ?></td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
