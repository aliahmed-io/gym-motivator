// main.js - micro-interactions and page-specific JS helpers for Personal Gym Motivator
document.addEventListener('DOMContentLoaded', function () {
  // Mark the page as ready so CSS can run entrance animations
  document.body.classList.add('ready');

  // Add a subtle pressed state when buttons are clicked
  document.querySelectorAll('.btn').forEach(function (btn) {
    btn.addEventListener('mousedown', function () {
      btn.classList.add('btn-pressed');
    });
    ['mouseup', 'mouseleave'].forEach(function (evt) {
      btn.addEventListener(evt, function () {
        btn.classList.remove('btn-pressed');
      });
    });
  });

  // Quotes page: fetch a new random quote via AJAX
  var newQuoteBtn = document.getElementById('new-quote-btn');
  if (newQuoteBtn) {
    var quoteText = document.getElementById('quote-text');
    var quoteAuthor = document.getElementById('quote-author');
    var quoteIdInput = document.getElementById('quote-id');

    newQuoteBtn.addEventListener('click', function (e) {
      e.preventDefault();
      newQuoteBtn.disabled = true;
      fetch('quotes_random.php')
        .then(function (res) {
          return res.json();
        })
        .then(function (data) {
          if (data && data.id) {
            quoteText.textContent = data.text;
            if (data.author) {
              quoteAuthor.textContent = '\u2014 ' + data.author;
            } else {
              quoteAuthor.textContent = '';
            }
            if (quoteIdInput) {
              quoteIdInput.value = data.id;
            }
            quoteText.classList.add('quote-pop');
            setTimeout(function () {
              quoteText.classList.remove('quote-pop');
            }, 400);
          }
        })
        .catch(function (err) {
          console.error(err);
        })
        .finally(function () {
          newQuoteBtn.disabled = false;
        });
    });
  }

  // Meals page: generate a quick meal idea based on selected ingredients
  var mealForm = document.getElementById('meal-form');
  if (mealForm) {
    var outputTitle = document.getElementById('meal-title');
    var outputDesc = document.getElementById('meal-description');
    var hiddenTitle = document.getElementById('meal-title-input');
    var hiddenDesc = document.getElementById('meal-description-input');
    var hiddenIngredients = document.getElementById('meal-ingredients-input');
    var saveSection = document.getElementById('save-meal-section');

    mealForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var checked = Array.prototype.slice
        .call(mealForm.querySelectorAll("input[name='ingredients[]']:checked"))
        .map(function (el) {
          return el.value;
        });
      if (checked.length === 0) {
        alert('Select at least one ingredient set.');
        return;
      }

      var submitBtn = mealForm.querySelector("button[type='submit']");
      if (submitBtn) {
        submitBtn.disabled = true;
      }

      var query = encodeURIComponent(checked.join(', '));

      fetch('meal_api.php?tags=' + query)
        .then(function (res) {
          return res.json();
        })
        .then(function (data) {
          if (!data || !data.meals || !data.meals.length) {
            alert('Could not load a meal suggestion right now. Please try again.');
            return;
          }

          // Use the first suggested meal from the API
          var meal = data.meals[0];
          outputTitle.textContent = meal.title;
          outputDesc.textContent = meal.description;

          if (hiddenTitle) hiddenTitle.value = meal.title;
          if (hiddenDesc) hiddenDesc.value = meal.description;
          if (hiddenIngredients) hiddenIngredients.value = meal.ingredients;

          if (saveSection) {
            saveSection.style.display = 'block';
          }
        })
        .catch(function (err) {
          console.error(err);
          alert('There was a problem contacting the meal API.');
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
          }
        });
    });
  }
});
