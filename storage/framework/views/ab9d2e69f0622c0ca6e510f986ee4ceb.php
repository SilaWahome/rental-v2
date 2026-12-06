<!DOCTYPE html>
<html>
<head>
    <title>Tenant Statement - <?php echo e($invoice->tenant->name); ?></title>
    <style>
        body { font-family: sans-serif; font-size: 13px; }
        .header { text-align: center; margin-bottom: 30px; }
        .info-section { margin-bottom: 20px; }
        .info-section table { width: 100%; border: none; }
        .info-section td { padding: 5px; border: none; }
        .main-table { width: 100%; border-collapse: collapse; }
        .main-table th, .main-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .main-table th { background-color: #f9f9f9; }
        .highlight-box { background: #f0f4f8; padding: 15px; border-radius: 5px; margin-top: 20px; }
        .status { font-weight: bold; text-transform: uppercase; }
        .excess { color: #27ae60; font-weight: bold; }
        .deficit { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($settings->logo): ?>
            <img src="<?php echo e(public_path('storage/' . $settings->logo)); ?>" height="60">
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <h2><?php echo e($settings->company_name); ?></h2>
        <h3>Financial Statement</h3>
    </div>

    <div class="info-section">
        <table>
            <tr>
                <td width="50%">
                    <strong>Tenant:</strong> <?php echo e($invoice->tenant->name); ?><br>
                    <strong>Email:</strong> <?php echo e($invoice->tenant->email); ?><br>
                    <strong>House:</strong> <?php echo e($invoice->tenant->house->house_number); ?> (<?php echo e($invoice->tenant->house->location->name); ?>)
                </td>
                <td width="50%" style="text-align: right;">
                    <strong>Date:</strong> <?php echo e(date('F Y', strtotime($invoice->year . '-' . $invoice->month . '-01'))); ?><br>
                    <strong>Generated:</strong> <?php echo e($timestamp); ?>

                </td>
            </tr>
        </table>
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th>Item Description</th>
                <th>Amount Due (Expected)</th>
                <th>Amount Paid</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Rent for <?php echo e(date('F Y', strtotime($invoice->year . '-' . $invoice->month . '-01'))); ?></td>
                <td><?php echo e(number_format($invoice->amount, 2)); ?> <?php echo e($settings->currency ?? 'USh'); ?></td>
                <td><?php echo e(number_format($invoice->total_paid, 2)); ?> <?php echo e($settings->currency ?? 'USh'); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="highlight-box">
        <?php $diff = $invoice->total_paid - $invoice->amount; ?>
        
        <table style="width: 100%; border: none;">
            <tr>
                <td><strong>Current Status:</strong></td>
                <td class="status"><?php echo e($invoice->status); ?></td>
            </tr>
            <tr>
                <td><strong>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($diff >= 0): ?> Excess Payment / Advance: <?php else: ?> Outstanding Balance: <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </strong></td>
                <td class="<?php echo e($diff >= 0 ? 'excess' : 'deficit'); ?>">
                    <?php echo e(number_format(abs($diff), 2)); ?> <?php echo e($settings->currency ?? 'USh'); ?>

                </td>
            </tr>
            <tr>
                <td><strong>Notes / Explanation:</strong></td>
                <td><?php echo e($invoice->notes ?: 'No additional notes.'); ?></td>
            </tr>
        </table>
    </div>

    <p style="margin-top: 30px;">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($diff > 0): ?>
            Thank you for paying in advance. The excess of <strong><?php echo e(number_format($diff, 2)); ?> <?php echo e($settings->currency ?? 'USh'); ?></strong> has been recorded in our finances and will be applied to your future obligations.
        <?php elseif($diff == 0): ?>
            Thank you for your complete payment.
        <?php else: ?>
            Please ensure the remaining balance of <strong><?php echo e(number_format(abs($diff), 2)); ?> <?php echo e($settings->currency ?? 'USh'); ?></strong> is cleared at your earliest convenience.
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </p>

    <div style="margin-top: 40px; text-align: center; color: #999; font-size: 11px;">
        <p>Contact us at <?php echo e($settings->email); ?> or <?php echo e($settings->phone); ?> for any queries.</p>
        <p>&copy; <?php echo e(date('Y')); ?> <?php echo e($settings->company_name); ?>. All rights reserved.</p>
    </div>
</body>
</html>
<?php /**PATH C:\wamp64\www\rental-website\rental-website\resources\views/pdf/tenant-statement.blade.php ENDPATH**/ ?>