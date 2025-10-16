// admin_orders.js

function quickFilter(type) {
  const today = new Date();
  let fromDate = "", toDate = today.toISOString().slice(0, 10);

  if (type === "today") {
    fromDate = toDate;
  } else if (type === "week") {
    const firstDayOfWeek = new Date(today);
    firstDayOfWeek.setDate(today.getDate() - today.getDay());
    fromDate = firstDayOfWeek.toISOString().slice(0, 10);
  } else if (type === "month") {
    const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    fromDate = firstDayOfMonth.toISOString().slice(0, 10);
  } else if (type === "clear") {
    fromDate = "";
    toDate = "";
  }

  document.getElementById("dateFrom").value = fromDate;
  document.getElementById("dateTo").value = toDate;
  renderOrders();
}

// You can also move renderOrders() and downloadCSV() here if you want
