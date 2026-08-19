<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TECHNICAL EXAM</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f5f7fa;
      color: #1a1a1a;
    }

    .navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      padding: 12px 24px;
      color: white;
      background-color: #1565c0;
    }

    .navbar h1 {
      margin: 0;
      font-size: 20px;
    }

    .nav-links {
      display: flex;
      gap: 16px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-size: 14px;
      padding: 6px 10px;
      border-radius: 6px;
      transition: background-color 0.15s ease;
    }

    .nav-links a:hover {
      background-color: rgba(255, 255, 255, 0.15);
      text-decoration: none;
    }

    .nav-links a.active {
      background-color: rgba(255, 255, 255, 0.25);
    }

    main {
      padding: 24px;
      max-width: 480px;
      margin: 0 auto;
    }

    .head {
      text-align: center;
      color: #555;
    }

    .head.hidden {
      display: none;
    }

    .head h1 {
      font-size: 18px;
      font-weight: normal;
    }

    .tool-card {
      display: none;
      background: white;
      border: 1px solid #e0e0e0;
      border-radius: 10px;
      padding: 20px;
    }

    .tool-card.active {
      display: block;
    }

    .tool-card h2 {
      margin-top: 0;
      font-size: 18px;
      color: #1565c0;
    }

    .tool-card p {
      margin-top: 4px;
      font-size: 14px;
      color: #666;
    }

    form label {
      display: block;
      font-size: 13px;
      font-weight: bold;
      margin: 14px 0 6px;
      color: #333;
    }

    form input[type="text"],
    form input[type="number"] {
      width: 100%;
      padding: 10px 12px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 6px;
      outline: none;
    }

    form input[type="text"]:focus,
    form input[type="number"]:focus {
      border-color: #1565c0;
      box-shadow: 0 0 0 2px rgba(21, 101, 192, 0.15);
    }

    form button {
      margin-top: 14px;
      width: 100%;
      padding: 10px 12px;
      font-size: 14px;
      font-weight: bold;
      color: white;
      background-color: #1565c0;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.15s ease;
    }

    form button:hover {
      background-color: #0d47a1;
    }

    .result {
      margin-top: 16px;
      padding: 10px 12px;
      border-radius: 6px;
      font-size: 14px;
      min-height: 18px;
      background-color: #f0f4f8;
      color: #1a1a1a;
      word-break: break-word;
    }

    .result:empty {
      display: none;
    }

    .result.error {
      background-color: #fdecea;
      color: #b3261e;
    }

    @media (max-width: 700px) {
      .navbar {
        align-items: flex-start;
        flex-direction: column;
      }

      .nav-links {
        flex-wrap: wrap;
      }
    }
  </style>
</head>
<body>
  <nav class="navbar" aria-label="Main navigation">
    <h1>TECHNICAL EXAM</h1>
    <div class="nav-links">
      <a href="#palindrome" data-target="palindrome">Palindrome</a>
      <a href="#fibonacci" data-target="fibonacci">Fibonacci</a>
      <a href="#factorial" data-target="factorial">Factorial</a>
      <a href="#anagram" data-target="anagram">Anagram</a>
      <a href="#fizzbuzz" data-target="fizzbuzz">FizzBuzz</a>
    </div>
  </nav>

  <main>

  <section class="head">
    <h1>Select a function first</h1>
  </section>

    <section class="tools" aria-label="Logic tools">
      <article class="tool-card" id="palindrome">
        <h2>Palindrome check</h2>
        <p>See whether a word or phrase reads the same backwards.</p>
        <form data-tool="palindrome">
          <label for="palindrome-input">Word or phrase</label>
          <div class="form-row"><input id="palindrome-input" type="text" placeholder="racecar" required><button type="submit">Check</button></div>
        </form>
        <div class="result" role="status"></div>
      </article>

      <article class="tool-card" id="fibonacci">
        <h2>Fibonacci sequence</h2>
        <p>Generate the first terms of the sequence, starting with 0 and 1.</p>
        <form data-tool="fibonacci">
          <label for="fibonacci-input">Number of terms (1–40)</label>
          <div class="form-row"><input id="fibonacci-input" type="number" min="1" max="40" placeholder="10" required><button type="submit">Generate</button></div>
        </form>
        <div class="result" role="status"></div>
      </article>

      <article class="tool-card" id="factorial">
        <h2>Factorial calculator</h2>
        <p>Calculate the product of every positive integer up to your number.</p>
        <form data-tool="factorial">
          <label for="factorial-input">Whole number (0–170)</label>
          <div class="form-row"><input id="factorial-input" type="number" min="0" max="170" placeholder="5" required><button type="submit">Calculate</button></div>
        </form>
        <div class="result" role="status"></div>
      </article>

      <article class="tool-card" id="anagram">
        <h2>Anagram checker</h2>
        <p>Compare two phrases while ignoring spaces, punctuation, and letter case.</p>
        <form data-tool="anagram">
          <label for="anagram-first">First word or phrase</label>
          <input id="anagram-first" type="text" placeholder="conversation" required>
          <label for="anagram-second">Second word or phrase</label>
          <div class="form-row"><input id="anagram-second" type="text" placeholder="voices rant on" required><button type="submit">Compare</button></div>
        </form>
        <div class="result" role="status"></div>
      </article>

      <article class="tool-card" id="fizzbuzz">
        <h2>FizzBuzz challenge</h2>
        <p>Enter an integer to list the numbers from 1 to that number.</p>
        <form data-tool="fizzbuzz">
          <label for="fizzbuzz-input">Integer</label>
          <div class="form-row"><input id="fizzbuzz-input" type="number" min="1" max="1000" placeholder="15" required><button type="submit">Run</button></div>
        </form>
        <div class="result" role="status"></div>
      </article>
    </section>
  </main>

  <script>
    const clean = (value) => value.toLowerCase().replace(/[^a-z0-9]/g, '');
    const showResult = (form, message, isError = false) => {
      const result = form.nextElementSibling;
      result.textContent = message;
      result.classList.toggle('error', isError);
    };

    const headSection = document.querySelector('.head');

    document.querySelectorAll('.nav-links a[data-target]').forEach((link) => {
      link.addEventListener('click', (event) => {
        event.preventDefault();

        // Hide the "select a function" prompt once a function is chosen
        headSection.classList.add('hidden');

        document.querySelectorAll('.tool-card').forEach((card) => card.classList.remove('active'));
        document.getElementById(link.dataset.target).classList.add('active');

        document.querySelectorAll('.nav-links a').forEach((a) => a.classList.remove('active'));
        link.classList.add('active');
      });
    });

    document.querySelectorAll('form[data-tool]').forEach((form) => {
      form.addEventListener('submit', (event) => {
        event.preventDefault();
        const tool = form.dataset.tool;

        if (tool === 'palindrome') {
          const value = clean(form.querySelector('input').value);
          showResult(form, value && value === [...value].reverse().join('') ? 'Yes, this is a palindrome.' : 'No, this is not a palindrome.', !value);
          return;
        }

        if (tool === 'fibonacci') {
          const count = Number(form.querySelector('input').value);
          if (!Number.isInteger(count) || count < 1 || count > 40) return showResult(form, 'Enter a whole number from 1 to 40.', true);
          const sequence = [];
          for (let index = 0, first = 0, second = 1; index < count; index += 1) {
            sequence.push(first);
            [first, second] = [second, first + second];
          }
          showResult(form, sequence.join(', '));
          return;
        }

        if (tool === 'factorial') {
          const number = Number(form.querySelector('input').value);
          if (!Number.isInteger(number) || number < 0 || number > 170) return showResult(form, 'Enter a whole number from 0 to 170.', true);
          let answer = 1;
          for (let value = 2; value <= number; value += 1) answer *= value;
          showResult(form, `${number}! = ${answer}`);
          return;
        }

        if (tool === 'fizzbuzz') {
          const number = Number(form.querySelector('input').value);
          if (!Number.isInteger(number) || number < 1 || number > 1000) return showResult(form, 'Enter an integer from 1 to 1000.', true);
          const output = [];
          for (let value = 1; value <= number; value += 1) {
            if (value % 15 === 0) output.push('fizzbuzz');
            else if (value % 3 === 0) output.push('fizz');
            else if (value % 5 === 0) output.push('buzz');
            else output.push(value);
          }
          showResult(form, output.join(', '));
          return;
        }

        const inputs = form.querySelectorAll('input');
        const first = clean(inputs[0].value);
        const second = clean(inputs[1].value);
        showResult(form, first && [...first].sort().join('') === [...second].sort().join('') ? 'Yes, these are anagrams.' : 'No, these are not anagrams.', !first || !second);
      });
    });
  </script>
</body>
</html>