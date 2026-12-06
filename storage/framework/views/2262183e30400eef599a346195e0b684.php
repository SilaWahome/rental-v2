<script>
    window.addEventListener('copy-to-clipboard', event => {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(event.detail.text).then(() => {
                // Success is handled by the notification in PHP
            }).catch(err => {
                console.error('Failed to copy: ', err);
            });
        } else {
            // Fallback for older browsers
            const textArea = document.createElement("textarea");
            textArea.value = event.detail.text;
            document.body.appendChild(textArea);
            textArea.select();
            try {
                document.execCommand('copy');
            } catch (err) {
                console.error('Fallback: Oops, unable to copy', err);
            }
            document.body.removeChild(textArea);
        }
    });
</script>
<?php /**PATH C:\wamp64\wamp64\www\rental-website\rental-website\resources\views/filament/scripts.blade.php ENDPATH**/ ?>