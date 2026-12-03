// SCRIPT MENU BURGER

const body = document.body;
const burger = document.querySelector(".burger");
const close = document.querySelector(".close");
const overlay = document.querySelector(".overlay");
const items = document.querySelector(".item");

function toggle(open) {
    body.classList.toggle("open", open);

}

burger.addEventListener("click", () => toggle(true));
close.addEventListener("click", () => toggle(false));
overlay.addEventListener("click", () => toggle(false));

items.forEach(item => {
    item.addEventListener("click", () => {
        item.forEach(i => i.classList.remove("active"));
        item.classList.add("active");
        toggle(false);
    })
})

document.addEventListener("keydown", e => {
    if (e.key === "Escape") toggle(false);
})