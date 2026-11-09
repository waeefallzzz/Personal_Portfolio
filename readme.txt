Hello peeps!

- Welcome to Rafols' Portfolio! -

Let this be your guide in portfolio deployment.


VERSIONS OF PROGRAMMING LANGUAGES USED IN THE PORTFOLIO

• HTML - HTML5
• CSS - CSS3
• JavaScript - ES6+ (no frameworks)
• PHP - 8.x (tested on PHP 8.2.12 from XAMPP)
• Vercel PHP Runtime - vercel-php@0.7.4


LOCAL VIEWING (XAMPP)

• Open the XAMPP Control Panel.
• Click "Start" beside Apache. (MySQL is not needed because the portfolio has no database.)
• Unzip the "portfolio-vercel-php_final" folder.
• Copy the project folder to C:\xampp\htdocs\portfolio-vercel-php
  (the folder must contain the "api", "includes" and "public" folders, plus vercel.json).
• Open your web browser and go to http://localhost/portfolio-vercel-php/
• The Home page will open. Use the menu at the top to visit Profile, Portfolio and Contact.
• Note: the folder name in htdocs must be the same as the name in the link.
  Example: if the folder is named "portfolio-vercel-php_final", use
  http://localhost/portfolio-vercel-php_final/


ONLINE PORTFOLIO VIEWING

• To view this online, copy this link and paste it in your web browser
  (Internet connection is REQUIRED):

  Link: https://portfolio-vercel-phpfinal.vercel.app/

• The Home page will open. Use the menu at the top (or the burger button on a phone)
  to visit Profile, Portfolio and Contact.


ONLINE DEPLOYMENT IN VERCEL
(These steps are for demonstration only. The portfolio is already deployed.)

• Create a new repository on GitHub.
• Push the whole project folder to that repository.
• Log in to vercel.com using your GitHub account.
• Click "Add New" and choose "Project".
• Find the repository and click "Import".
• Leave the build settings as they are. No build command is needed.
  Vercel reads the vercel.json file automatically.
• Click "Deploy" and wait for it to finish.
• Open the link that Vercel gives you to view the online portfolio.
• Every push to the main branch redeploys the site automatically.