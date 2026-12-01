/* Tyra (Front-end): JavaScript Skeleton for now */

//  Page elements
const checkForm   = document.getElementById("check-form");
const addForm     = document.getElementById("add-form");
const senderEmail = document.getElementById("sender-email");
const emailTitle = document.getElementById("email-title");
const emailBody = document.getElementById("email-body");
const verdictEl   = document.getElementById("result-verdict");
const reasonsEl   = document.getElementById("result-reasons");
const exampleList = document.getElementById("example-list");
const addMessage = document.getElementById("add-message");

//  Analyze an email or link 
// Sends the text to php/process.php
// DEAN (PHP): process.php returns JSON like { "verdict": "...", "reasons": ["...", "..."] }
// NAZIFA (Regex + Testing): the regex matching happens on the PHP side, results come back here
checkForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  // Clear previous results.
  verdictEl.textContent = "Analyzing...";
  reasonsEl.innerHTML = "";

  try {
    const formData = new FormData(checkForm);

    const response = await fetch(checkForm.action, {
      method: "POST",
      body: formData
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.error || "Something went wrong.");
    }

    verdictEl.textContent = "Verdict: " + data.verdict;

    data.reasons.forEach((reason) => {
      const li = document.createElement("li");
      li.textContent = reason;
      reasonsEl.appendChild(li);
    });

    if (data.reasons.length === 0) {
      const li = document.createElement("li");
      li.textContent = "No suspicious indicators were detected.";
      reasonsEl.appendChild(li);
    }

  } catch (error) {
    verdictEl.textContent = "Analysis failed";
    reasonsEl.textContent = error.message;
  }
});


//  Load the known scam emails 
// DEAN (PHP): php/get_examples.php returns the list from data/scam_emails.txt as JSON
// BRIAN (Server/Database): if examples move to a database, the data comes from there instead

async function loadExamples() {
  // Clear the existing list
  exampleList.innerHTML = "";

  try {
    // Request the examples from PHP
    const response = await fetch("php/get_examples.php");

    const examples = await response.json();

    if (!response.ok) {
      throw new Error(examples.error || "Could not load examples.");
    }

    // Display each scam email
    examples.forEach((email) => {
      const li = document.createElement("li");

      li.textContent = email.sender;

      exampleList.appendChild(li);
    });

    // Show a message if there are no examples
    if (examples.length === 0) {
      exampleList.textContent = "No known scam emails have been added yet.";
    }

    // If there was an error loading, report it
  } catch (error) {
    exampleList.textContent = "Error loading examples: " + error.message;
  }
}


//  Add a new scam email 
// DEAN (PHP): php/add_example.php saves it to data/scam_emails.txt
// BRIAN (Server/Database): save to the database instead, if used
addForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  addMessage.textContent = "Saving email...";

  try {
    const formData = new FormData(addForm);

    const response = await fetch(addForm.action, {
      method: "POST",
      body: formData
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.error || "Could not save email.");
    }

    addMessage.textContent = data.message;
    addForm.reset();
    await loadExamples();

  } catch (error) {
    addMessage.textContent = "Error: " + error.message;
  }
});

//  Run on page load 
loadExamples();
