
// Check if the 'counter' key exists in localStorage
if (!localStorage.getItem('counter')) {
    // If it doesn't exist, create it and set the initial value to 0
    localStorage.setItem('counter', 40140);
}

// Get the current count from localStorage
let count = parseInt(localStorage.getItem('counter'));

// Increment the count by 1
count++;

// Update the counter element in the HTML
document.getElementById('counter').innerText = count;

// Update the count in localStorage
localStorage.setItem('counter', count);
