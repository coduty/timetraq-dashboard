<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - <?= htmlspecialchars($employee_name) ?> - <?= htmlspecialchars($period) ?></title>
</head>
<body style="font-family: 'Helvetica', 'Arial', sans-serif; margin: 0; padding: 0; background-color: #ffffff; font-size: 14px; color: #333;">
    
    <!-- Wrapper for the entire payslip -->
    <div style="max-width: 850px; margin: 2rem auto; background-color: #ffffff; padding: 2.5rem; border: 1px solid #eee;">
        
        <!-- Header Section: Converted to a table for Dompdf compatibility -->
        <table style="width: 100%; border-collapse: collapse; border-bottom: 2px solid #000000; padding-bottom: 1rem; margin-bottom: 1.5rem;">
            <tr>
                <!-- Left column for logo and employee details -->
                <td style="vertical-align: top;">
                    <table style="border-collapse: collapse;">
                        <tr>
                            <td style="width: 150px; padding-right: 1.5rem; vertical-align: top;">
                                <img src="<?= htmlspecialchars(base_url('assets/logo1.png')) ?>" alt="Logo" style="width:150px; object-fit:cover; border-radius:50%;">
                            </td>
                            <td style="vertical-align: top;">
                                <div style="display: table;">
                                    <div style="display: table-row;">
                                        <span style="display: table-cell; padding-right: 10px; font-weight: bold;">UNIT</span>
                                        <span style="display: table-cell;">: <?= htmlspecialchars($unit) ?></span>
                                    </div>
                                    <div style="display: table-row;">
                                        <span style="display: table-cell; padding-right: 10px; font-weight: bold;">NIK</span>
                                        <span style="display: table-cell;">: <?= htmlspecialchars($employee_id) ?></span>
                                    </div>
                                    <div style="display: table-row;">
                                        <span style="display: table-cell; padding-right: 10px; font-weight: bold;">NAMA</span>
                                        <span style="display: table-cell;">: <?= htmlspecialchars($employee_name) ?></span>
                                    </div>
                                    <div style="display: table-row;">
                                        <span style="display: table-cell; padding-right: 10px; font-weight: bold;">JABATAN</span>
                                        <span style="display: table-cell;">: <?= htmlspecialchars($position) ?></span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
                <!-- Right column for Period -->
                <td style="text-align: right; font-weight: bold; font-size: 1rem; vertical-align: top;">
                    PERIODE : <?= htmlspecialchars($period) ?>
                </td>
            </tr>
        </table>

        <!-- Main Content: Converted to a table for two-column layout -->
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <!-- Earnings (Penerimaan) Section -->
                <td style="width: 48%; vertical-align: top;">
                    <div style="font-weight: bold; text-align: center; margin-bottom: 1rem; font-size: 0.9rem; letter-spacing: 0.5px; text-transform: uppercase;">Penerimaan</div>
                    <table style="width: 100%; margin-bottom: 0.5rem;"><tr><td>Gaji Pokok</td><td style="text-align:right;">Rp <?= number_format($base_salary, 0, ',', '.') ?></td></tr></table>
                    <?php 
                    $total_allowance = 0 + $base_salary;
                    if (isset($allowances) && is_array($allowances)) {
                        foreach ($allowances as $name => $amount): 
                            $total_allowance += $amount;
                    ?>
                    <table style="width: 100%; margin-bottom: 0.5rem;"><tr><td><?= htmlspecialchars($name) ?></td><td style="text-align:right;">Rp <?= number_format($amount, 0, ',', '.') ?></td></tr></table>
                    <?php endforeach; } ?>
                    
                    <div style="font-weight: bold; border-top: 1px solid #000000; margin-top: 1rem; padding-top: 0.75rem;">
                         <table style="width: 100%;"><tr><td>Jumlah</td><td style="text-align:right;">Rp <?= number_format($total_allowance, 0, ',', '.') ?></td></tr></table>
                    </div>
                </td>
                
                <!-- Spacer Column -->
                <td style="width: 4%;"></td>

                <!-- Deductions (Potongan) Section -->
                <td style="width: 48%; vertical-align: top;">
                    <div style="font-weight: bold; text-align: center; margin-bottom: 1rem; font-size: 0.9rem; letter-spacing: 0.5px; text-transform: uppercase;">Potongan</div>
                    <?php 
                    $total_deduction = 0;
                     if (isset($deductions) && is_array($deductions)) {
                        foreach ($deductions as $name => $amount): 
                            $total_deduction += $amount;
                    ?>
                    <table style="width: 100%; margin-bottom: 0.5rem;"><tr><td><?= htmlspecialchars($name) ?></td><td style="text-align:right;">Rp <?= is_numeric($amount) ? number_format($amount, 0, ',', '.') : '-' ?></td></tr></table>
                    <?php endforeach; } ?>
                    
                    <div style="font-weight: bold; border-top: 1px solid #000000; margin-top: 1rem; padding-top: 0.75rem;">
                        <table style="width: 100%;"><tr><td>Jumlah</td><td style="text-align:right;">Rp <?= number_format($total_deduction, 0, ',', '.') ?></td></tr></table>
                    </div>
                     <div style="font-weight: bold; border-top: 1px solid #000000; margin-top: 1rem; padding-top: 0.75rem;">
                        <table style="width: 100%;"><tr><td style="text-align:right;">Rp <?= number_format($total_allowance - $total_deduction, 0, ',', '.') ?></td></tr></table>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Footer Section: Using a table for layout. This is the corrected part. -->
        <table style="width: 100%; border-collapse: collapse; margin-top: 3rem;">
             <tr>
                <!-- Left Column for Payment Info -->
                <td style="width: 50%; vertical-align: bottom;">
                    <div style="border: 1px solid #ccc; padding: 1rem; border-radius: 5px; font-size: 0.85rem;">
                        <p style="font-weight: bold; margin: 0 0 0.5rem 0;">Pembayaran</p>
                        <p style="margin: 0.25rem 0;">Transfer Bank : <?= htmlspecialchars($bank_name ?? '') ?></p>
                        <p style="margin: 0.25rem 0;">A/N : <?= htmlspecialchars($account_name ?? '') ?></p>
                    </div>
                </td>
                <!-- Right Column for Signatures -->
                <td style="width: 50%; vertical-align: bottom;">
                    <table style="width: 100%; text-align: center; border-collapse: collapse;">
                        <tr>
                            <td>
                                <p style="margin:0;">Dibuat Oleh</p>
                                <div style="border-top: 1px solid #000000; width: 180px; margin-top: 4rem; margin-left: auto; margin-right: auto;"></div>
                                <p style="font-weight: bold; margin-top: 0.5rem;">Dept. Acc</p>
                            </td>
                            <td>
                                <p style="margin:0;">Diterima Oleh</p>
                                <div style="border-top: 1px solid #000000; width: 180px; margin-top: 4rem; margin-left: auto; margin-right: auto;"></div>
                                <p style="font-weight: bold; margin-top: 0.5rem;"><?= htmlspecialchars($employee_name) ?></p>
                            </td>
                        </tr>
                    </table>
                </td>
             </tr>
        </table>
    </div>

</body>
</html>
