window.toggleSelectAll = function (tableId, source) {

    const table = document.getElementById(tableId);

    if (!table) return;

    table.querySelectorAll('input[name="selected_items[]"]').forEach(function (checkbox) {

        checkbox.checked = source.checked;

    });

};
