document.addEventListener('DOMContentLoaded', function() {
    const display = document.getElementById('display');
    const keys = document.querySelectorAll('.calculator .keys button');
  
    keys.forEach(key => {
      key.addEventListener('click', () => {
        const keyValue = key.textContent;
        
        if (keyValue === '=') {
          try {
            display.textContent = eval(display.textContent);
          } catch (error) {
            display.textContent = 'Error';
          }
        } else if (keyValue === 'C') {
          display.textContent = '0';
        } else {
          if (display.textContent === '0') {
            display.textContent = keyValue;
          } else {
            display.textContent += keyValue;
          }
        }
      });
    });
  });
  