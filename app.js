/* Tyra (Front-end): JavaScript Skeleton for now */

//  Page elements
const checkForm   = document.getElementById("check-form");
const addForm     = document.getElementById("add-form");
const inputText   = document.getElementById("input-text");
const verdictEl   = document.getElementById("result-verdict");
const reasonsEl   = document.getElementById("result-reasons");
const exampleList = document.getElementById("example-list");

//  Analyze an email or link 
// Sends the text to php/analyze.php
// DEAN (PHP): analyze.php returns JSON like { "verdict": "...", "reasons": ["...", "..."] }
// NAZIFA (Regex + Testing): the regex matching happens on the PHP side, results come back here
checkForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  // TODO: send inputText.value to php/analyze.php with fetch()
  // TODO: put the verdict in verdictEl and each reason in reasonsEl
});

//  Load the known scam emails 
// DEAN (PHP): php/get_examples.php returns the list from data/scam_emails.txt as JSON
// BRAIN (Server/Database): if examples move to a database, the data comes from there instead
async function loadExamples() {
  // TODO: fetch php/get_examples.php
  // TODO: add each example to exampleList
}

//  Add a new scam email 
// DEAN (PHP): php/add_example.php saves it to data/scam_emails.txt
// BRAIN (Server/Database): save to the database instead, if used
addForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  // TODO: send the title and body to php/add_example.php with fetch()
  // TODO: call loadExamples() again to refresh the list
});

//  Run on page load 
loadExamples();
