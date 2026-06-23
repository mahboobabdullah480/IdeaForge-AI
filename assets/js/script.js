document.getElementById("generateBtn").addEventListener("click", function () {


fetch("api/smartIdea.php")
.then(function(response){
    return response.json();
})
.then(function(data){

    document.getElementById("title").innerText = data.title;
    document.getElementById("description").innerText = data.description;
    document.getElementById("category").innerText = data.category;
    document.getElementById("difficulty").innerText = data.difficulty;
    document.getElementById("budget").innerText = data.budget;
    document.getElementById("technology").innerText = data.technology;
    document.getElementById("duration").innerText = data.duration;
    document.getElementById("success_rate").innerText = data.success_rate;

    document.getElementById("profitability").innerText = data.profitability;
    document.getElementById("market_size").innerText = data.market_size;
    document.getElementById("execution_ease").innerText = data.execution_ease;
    document.getElementById("saveBtn").style.display = "inline-block";
    document.getElementById("level").innerText = data.level;
    document.getElementById("problem").innerText = data.problem;
    fetch("api/saveHistory.php", {

    method: "POST",

    headers: {
        "Content-Type": "application/json"
    },

    body: JSON.stringify(data)

});

const scoreBar = document.getElementById("scoreBar");

scoreBar.style.width = data.score + "%";
scoreBar.innerText = data.score + "%";


})
.catch(function(error){
    console.error(error);
});


});

document.getElementById("saveBtn").addEventListener("click", function(){


console.log("Save Clicked");

const idea = {
    title: document.getElementById("title").innerText,
    description: document.getElementById("description").innerText,
    category: document.getElementById("category").innerText,
    budget: document.getElementById("budget").innerText,
    technology: document.getElementById("technology").innerText,
    duration: document.getElementById("duration").innerText,
    success_rate: document.getElementById("success_rate").innerText,

    profitability: document.getElementById("profitability").innerText,
    market_size: document.getElementById("market_size").innerText,
    execution_ease: document.getElementById("execution_ease").innerText
};

console.log(idea);

fetch("api/saveIdea.php", {
    method: "POST",
    headers: {
        "Content-Type": "application/json"
    },
    body: JSON.stringify(idea)
})
.then(function(response){
    return response.json();
})
.then(function(data){

    console.log(data);

    if(data.status === "success"){
        alert("تم حفظ الفكرة بنجاح");
    }else{
        alert("فشل الحفظ");
    }

})
.catch(function(error){
    console.error(error);
});


});


document.addEventListener("DOMContentLoaded", () => {

    const themeBtn =
    document.getElementById("toggle-mode");

    const body = document.body;

    const savedTheme =
    localStorage.getItem("theme");

    if(savedTheme === "dark"){

        body.classList.add("dark-mode");

        if(themeBtn){
            themeBtn.innerHTML = "☀️";
        }

    }

    if(themeBtn){

        themeBtn.addEventListener("click", () => {

            body.classList.toggle("dark-mode");

            const isDark =
            body.classList.contains("dark-mode");

            localStorage.setItem(
                "theme",
                isDark ? "dark" : "light"
            );

            themeBtn.innerHTML =
            isDark ? "☀️" : "🌙";

        });

    }

});
