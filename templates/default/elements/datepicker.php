<?php 
// Custom Date Picker for PHPJabbers Job Listing Script
// This file is included within the main HTML body (e.g., in your search form template)
// Detect current language/locale
// Primary method: Use PHPJabbers built-in utility (works in most contexts)
if (function_exists('pjUtil::getLocaleId')) {
    $locale_id = pjUtil::getLocaleId();
} else {
    // Fallback if pjUtil is not available in this include scope
    $locale_id = isset($_GET['locale']) ? (int)$_GET['locale'] : 
                 (isset($_SESSION['locale']) ? $_SESSION['locale'] : 1);
}

$is_arabic = ($locale_id == 2);  // 2 = Arabic in your setup (1 = English)

// Define translated strings
$placeholder   = $is_arabic ? 'اختر نطاق تاريخ مخصص' : 'Select custom date range';
$range_one     = $is_arabic ? 'يوم واحد' : 'day apart';          // Singular tooltip
$range_other   = $is_arabic ? 'أيام' : 'days apart';             // Plural tooltip
?>

<script src="https://cdn.jsdelivr.net/npm/@easepick/bundle@1.2.1/dist/index.umd.min.js"></script>

<style>
    /* Styling for the date picker input */
    #datepicker {
        width: 100%;
        margin-top: 0; 
        height: 46px; 
        border: 1px solid #ccc; 
        font-size: 16px; 
        padding-left: 10px;
        padding-right: 10px;   /* Balanced padding for RTL */
        text-align: inherit;   /* Inherits direction for proper RTL alignment */
        direction: <?php echo $is_arabic ? 'rtl' : 'ltr'; ?>;  /* RTL text direction in Arabic */
    }
</style>

<!-- Date picker input with translated placeholder -->
<input id="datepicker" placeholder="<?php echo htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8'); ?>" />

<script>
    const picker = new easepick.create({
        element: document.getElementById('datepicker'),
        css: [
            'https://cdn.jsdelivr.net/npm/@easepick/bundle@1.2.1/dist/index.css',
        ],
        plugins: ['RangePlugin'],
        format: "YYYY-MM-DD",
        rtl: <?php echo $is_arabic ? 'true' : 'false'; ?>,  // Auto RTL layout for Arabic
        RangePlugin: {
            tooltipNumber(num) {
                return num - 1;
            },
            locale: {
                one: "<?php echo addslashes($range_one); ?>",
                other: "<?php echo addslashes($range_other); ?>",
            },
        },
    });

    // Handle date selection and update hidden fields
    picker.on('select', (e) => {
        const { start, end } = e.detail;
        
        const startDate = start ? start.format('YYYY-MM-DD') : '';
        const endDate = end ? end.format('YYYY-MM-DD') : '';
        
        const startField = document.getElementById('start_date_field');
        const endField = document.getElementById('end_date_field');

        if (startField && endField) {
            startField.value = startDate;
            endField.value = endDate;
        } else {
            console.error("PJ Date Range: Hidden fields (start_date_field/end_date_field) not found. Check your search form template.");
        }
    });

    // Handle clearing the picker
    picker.on('clear', (e) => {
        const startField = document.getElementById('start_date_field');
        const endField = document.getElementById('end_date_field');

        if (startField && endField) {
            startField.value = '';
            endField.value = '';
        }
    });
</script>