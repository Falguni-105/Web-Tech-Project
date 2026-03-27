fetch('api.php?type=monthly')
.then(res => res.json())
.then(data => {
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: data.months,
            datasets: [{
                label: 'Monthly Expense',
                data: data.amounts,
                backgroundColor: 'skyblue'
            }]
        }
    });
});

fetch('api.php?type=budget')
.then(res => res.json())
.then(data => {
    let color = (data.spent > data.budget) ? 'red' : 'green';

    new Chart(document.getElementById('donutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Spent','Remaining'],
            datasets: [{
                data: [data.spent, data.budget-data.spent],
                backgroundColor: [color,'lightgray']
            }]
        }
    });
});
function openModal(id){
    document.getElementById(id).style.display = "flex";
}

function closeModal(id){
    document.getElementById(id).style.display = "none";
}

document.getElementById("expenseForm").addEventListener("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch("add_expense.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
        location.reload();
    });
});

function showAddCategory(){
    document.getElementById("newCategoryBox").style.display = "block";
}

function addCategory(){
    let name = document.getElementById("newCategoryName").value;

    fetch("add_category.php", {
        method: "POST",
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: "name=" + name
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
        location.reload();
    });
}

