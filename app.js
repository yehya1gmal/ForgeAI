"use strict";

const form = document.querySelector("#build-form");
const brief = document.querySelector("#brief");
const count = document.querySelector("#brief-count");
const status = document.querySelector("#request-status");
const output = document.querySelector("#api-output code");
const typeButtons = [...document.querySelectorAll(".type-button")];
let projectType = "web";

const examples = {
  web: "Create a responsive client portal with a public marketing site, account sign-in, project status screens, billing inputs, and a PHP API for project data.",
  game: "Create a browser puzzle game with keyboard and touch input, a level editor, score persistence, a PHP leaderboard endpoint, and a playable output.",
  tool: "Create an operations tool with a JavaScript dashboard, CSV import, PHP validation endpoints, integration status checks, and a downloadable output report.",
};

function updateCount() {
  count.textContent = `${brief.value.length}/1600`;
}

function selectType(nextType) {
  projectType = nextType;
  typeButtons.forEach((button) => button.classList.toggle("active", button.dataset.projectType === nextType));
}

function writeOutput(payload) {
  output.textContent = JSON.stringify(payload, null, 2);
}

brief.addEventListener("input", updateCount);
updateCount();

typeButtons.forEach((button) => {
  button.addEventListener("click", () => selectType(button.dataset.projectType));
});

document.querySelectorAll("[data-scroll-to]").forEach((button) => {
  button.addEventListener("click", () => document.getElementById(button.dataset.scrollTo)?.scrollIntoView({ behavior: "smooth", block: "center" }));
});

document.querySelectorAll("[data-example]").forEach((button) => {
  button.addEventListener("click", () => {
    const type = button.dataset.example;
    selectType(type);
    brief.value = examples[type];
    updateCount();
    document.querySelector("#composer").scrollIntoView({ behavior: "smooth", block: "center" });
    brief.focus();
  });
});

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const value = brief.value.trim();

  if (value.length < 12) {
    status.textContent = "Add a little more product intent before forging the blueprint.";
    status.classList.add("error");
    brief.focus();
    return;
  }

  status.classList.remove("error");
  status.textContent = "Mapping the product, services, and delivery outputs…";
  writeOutput({ status: "building", message: "PHP API is processing the product brief." });

  const submit = form.querySelector("button[type='submit']");
  submit.disabled = true;
  submit.textContent = "Forging…";

  try {
    const response = await fetch("api/build.php", {
      method: "POST",
      headers: { "Content-Type": "application/json", Accept: "application/json" },
      body: JSON.stringify({ brief: value, projectType }),
    });
    const payload = await response.json();
    if (!response.ok) throw new Error(payload.error || "The PHP API could not create this blueprint.");
    status.textContent = `Blueprint ${payload.id} is ready: ${payload.title}.`;
    writeOutput(payload);
  } catch (error) {
    status.textContent = error.message || "The request could not be completed.";
    status.classList.add("error");
    writeOutput({ status: "error", message: error.message || "Request failed" });
  } finally {
    submit.disabled = false;
    submit.textContent = "✦ Forge it";
  }
});
