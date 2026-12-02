$(document).ready(function () {
  $("#basic-datatable").DataTable({
    language: {
      searchPlaceholder: "Search records...",
      paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
    },
    drawCallback: function () {
      $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
    },
  });
  var hasCustomPaginate = $("#datatable-buttons").closest(".card-body").find(".adm-table-footer").length > 0;
  var a = $("#datatable-buttons").DataTable({
    "pageLength": 100,
    paging: !hasCustomPaginate,
    info: !hasCustomPaginate,
    lengthChange: !1,
    buttons: [
      { extend: "copy", text: "<i class='fe-copy me-1'></i> Copy", className: "btn-light" },
      { extend: "print", text: "<i class='fe-printer me-1'></i> Print", className: "btn-light" },
      { extend: "pdf", text: "<i class='fe-file-text me-1'></i> PDF", className: "btn-light" },
    ],
    language: {
      searchPlaceholder: "Search records...",
      paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
    },
  });
  $("#selection-datatable").DataTable({
    select: { style: "multi" },
    language: {
      searchPlaceholder: "Search records...",
      paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
    },
    drawCallback: function () {
      $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
    },
  }),
    $("#key-datatable").DataTable({
      keys: !0,
      language: {
      searchPlaceholder: "Search records...",
      paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
    },
      drawCallback: function () {
        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
      },
    }),
    a.buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),
    $("#alternative-page-datatable").DataTable({
      pagingType: "full_numbers",
      drawCallback: function () {
        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
      },
    }),
    $("#scroll-vertical-datatable").DataTable({
      scrollY: "350px",
      scrollCollapse: !0,
      paging: !1,
      language: {
      searchPlaceholder: "Search records...",
      paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
    },
      drawCallback: function () {
        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
      },
    }),
    $("#scroll-horizontal-datatable").DataTable({
      scrollX: !0,
      language: {
      searchPlaceholder: "Search records...",
      paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
    },
      drawCallback: function () {
        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
      },
    }),
    $("#complex-header-datatable").DataTable({
      language: {
      searchPlaceholder: "Search records...",
      paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
    },
      drawCallback: function () {
        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
      },
      columnDefs: [{ visible: !1, targets: -1 }],
    }),
    $("#row-callback-datatable").DataTable({
      language: {
      searchPlaceholder: "Search records...",
      paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
    },
      drawCallback: function () {
        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
      },
      createdRow: function (a, e, t) {
        15e4 < +e[5].replace(/[\$,]/g, "") && $("td", a).eq(5).addClass("text-danger");
      },
    }),
    $("#state-saving-datatable").DataTable({
      stateSave: !0,
      language: {
      searchPlaceholder: "Search records...",
      paginate: { previous: "<i class='mdi mdi-chevron-left'>", next: "<i class='mdi mdi-chevron-right'>" }
    },
      drawCallback: function () {
        $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
      },
    }),
    $(".dataTables_length select").addClass("form-select form-select-sm"),
    $(".dataTables_length select").removeClass("custom-select custom-select-sm"),
    $(".dataTables_length label").addClass("form-label");
});
