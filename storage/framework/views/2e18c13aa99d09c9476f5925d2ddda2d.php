<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; line-height: 1.6; }
        .container { padding: 30px; border: 1px solid #eee; }
        .header { display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #F53003; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { max-height: 80px; }
        .company-info { text-align: right; }
        .company-name { font-size: 20px; font-weight: bold; color: #F53003; text-transform: uppercase; }
        
        .receipt-title { font-size: 24px; font-weight: bold; text-align: center; margin-bottom: 20px; color: #333; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        
        .info-grid { width: 100%; margin-bottom: 30px; }
        .info-grid td { vertical-align: top; padding: 5px 0; }
        .label { font-weight: bold; width: 150px; color: #666; }
        
        .breakdown { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .breakdown th { background-color: #f8f9fa; border-bottom: 2px solid #dee2e6; padding: 10px; text-align: left; }
        .breakdown td { padding: 10px; border-bottom: 1px solid #dee2e6; }
        .breakdown .amount { text-align: right; }
        
        .total-section { text-align: right; margin-top: 20px; }
        .total-amount { font-size: 18px; font-weight: bold; color: #F53003; border-top: 2px solid #333; display: inline-block; padding-top: 5px; }
        
        .signature-section { margin-top: 50px; border-top: 1px solid #eee; padding-top: 20px; }
        .signature-line { font-family: 'cursive', sans-serif; font-size: 18px; color: #333; margin-top: 10px; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <table style="width: 100%;">
                <tr>
                    <td>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings?->logo): ?>
                            <img src="<?php echo e(public_path('storage/' . $settings->logo)); ?>" class="logo">
                        <?php else: ?>
                            <div class="company-name"><?php echo e($settings->company_name ?? 'Rental System'); ?></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td class="company-info">
                        <div class="company-name"><?php echo e($settings->company_name ?? 'Rental System'); ?></div>
                        <div><?php echo e($settings->address ?? 'N/A'); ?></div>
                        <div>Phone: <?php echo e($settings->phone ?? 'N/A'); ?></div>
                        <div>Email: <?php echo e($settings->email ?? 'N/A'); ?></div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="receipt-title">PAYMENT RECEIPT</div>

        <table class="info-grid">
            <tr>
                <td class="label">Receipt Number:</td>
                <td>REC-<?php echo e(str_pad($invoice->id, 5, '0', STR_PAD_LEFT)); ?></td>
                <td class="label">Date:</td>
                <td><?php echo e(now()->format('d M Y')); ?></td>
            </tr>
            <tr>
                <td class="label">Client Name:</td>
                <td><?php echo e($invoice->tenant->name); ?></td>
                <td class="label">House Details:</td>
                <td><?php echo e($invoice->tenant->house->house_number); ?> - <?php echo e($invoice->tenant->house->location->name); ?></td>
            </tr>
            <tr>
                <td class="label">Billing Period:</td>
                <td><?php echo e($invoice->month); ?> / <?php echo e($invoice->year); ?></td>
                <td class="label">Payment Status:</td>
                <td style="color: green; font-weight: bold;">PAID</td>
            </tr>
        </table>

        <table class="breakdown">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="amount">Amount (<?php echo e($settings->currency ?? 'USh'); ?>)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Rent for <?php echo e($invoice->month); ?> / <?php echo e($invoice->year); ?></td>
                    <td class="amount"><?php echo e(number_format($invoice->amount, 2)); ?></td>
                </tr>
                <tr>
                    <td>Garbage Fee</td>
                    <td class="amount"><?php echo e(number_format($utilities?->garbage_fee ?? 0, 2)); ?></td>
                </tr>
                <tr>
                    <td>Water Fee</td>
                    <td class="amount"><?php echo e(number_format(($utilities?->total_amount ?? 0) - ($utilities?->garbage_fee ?? 0), 2)); ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td style="text-align: right; font-weight: bold;">TOTAL PAID:</td>
                    <td class="amount total-amount"><?php echo e(number_format($invoice->amount + ($utilities?->total_amount ?? 0), 2)); ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="signature-section">
            <div>Authorized Signature:</div>
            <div class="signature-line"><?php echo e($settings->company_name); ?></div>
            <div style="margin-top: 5px; font-size: 10px; color: #666;">This is a computer-generated receipt and does not require a physical stamp.</div>
        </div>

        <div class="footer">
            Thank you for your business! | <?php echo e($settings->company_name); ?>

        </div>
    </div>
</body>
</html>
<?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/pdf/receipt.blade.php ENDPATH**/ ?>