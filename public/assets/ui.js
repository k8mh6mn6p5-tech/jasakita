const menu = document.querySelector(".mobile");
menu?.addEventListener("click", () => {
    menu.setAttribute(
        "aria-expanded",
        document.querySelector("#nav").classList.toggle("open"),
    );
});
document.querySelectorAll("[data-confirm]").forEach((form) =>
    form.addEventListener("submit", (event) => {
        const message =
            event.submitter?.value === "delete"
                ? "Hapus data ini secara permanen?"
                : form.dataset.confirm;
        if (!confirm(message)) event.preventDefault();
    }),
);
const category = document.querySelector('[name="category"]');
const skill = document.querySelector('[name="skill"]');
if (category && skill) {
    function filterSkills() {
        for (const option of skill.options) {
            option.hidden = Boolean(
                category.value &&
                option.value &&
                option.dataset.group !== category.value,
            );
            option.disabled = option.hidden;
        }
        if (skill.selectedOptions[0]?.hidden) skill.value = "";
    }
    category.addEventListener("change", filterSkills);
    filterSkills();
}
