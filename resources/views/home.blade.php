<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Portfolio</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Arial', sans-serif;
      line-height: 1.6;
      color: #333;
      background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
      min-height: 100vh;
    }

    header {
      background: #1976d2;
      color: #fff;
      padding: 20px 0;
      text-align: center;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    header h1 {
      font-size: 2.5em;
      margin-bottom: 10px;
    }

    nav {
      margin-top: 10px;
    }

    nav a {
      color: #fff;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #42a5f5;
    }

    section {
      padding: 60px 20px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .hero {
      background: linear-gradient(135deg, #42a5f5 0%, #1976d2 100%);
      color: #fff;
      text-align: center;
      padding: 100px 20px;
    }

    .hero h2 {
      font-size: 3em;
      margin-bottom: 20px;
    }

    .hero p {
      font-size: 1.2em;
      margin-bottom: 30px;
    }

    .btn {
      background: #fff;
      color: #1976d2;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: background 0.3s;
    }

    .btn:hover {
      background: #e3f2fd;
    }

    .about, .skills, .projects, .contact {
      background: #fff;
      margin: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      padding: 40px;
    }

    .about h3, .skills h3, .projects h3, .contact h3 {
      color: #1976d2;
      margin-bottom: 20px;
      font-size: 2em;
    }

    .skills ul {
      list-style: none;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
    }

    .skills li {
      background: #e3f2fd;
      color: #1976d2;
      padding: 10px 20px;
      margin: 10px;
      border-radius: 20px;
      font-weight: bold;
    }

    .projects .project {
      margin-bottom: 30px;
      padding: 20px;
      background: #f8f9fa;
      border-radius: 10px;
      border-left: 5px solid #42a5f5;
    }

    .projects h4 {
      color: #1976d2;
      margin-bottom: 10px;
    }

    .contact form {
      display: flex;
      flex-direction: column;
    }

    .contact input, .contact textarea {
      margin-bottom: 15px;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1em;
    }

    .contact button {
      background: #1976d2;
      color: #fff;
      padding: 10px;
      border: none;
      border-radius: 5px;
      font-size: 1em;
      cursor: pointer;
      transition: background 0.3s;
    }

    .contact button:hover {
      background: #42a5f5;
    }

    footer {
      background: #1976d2;
      color: #fff;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }

    @media (max-width: 768px) {
      .hero h2 {
        font-size: 2em;
      }

      .skills ul {
        flex-direction: column;
        align-items: center;
      }

      section {
        padding: 40px 10px;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>My Portfolio</h1>
    <nav>
      <a href="#about">About</a>
      <a href="#skills">Skills</a>
      <a href="#projects">Projects</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <section class="hero">
    <h2>Welcome to My Portfolio</h2>
    <p>I'm a passionate developer creating amazing web experiences.</p>
    <a href="#contact" class="btn">Get In Touch</a>
  </section>

  <section id="about" class="about">
    <h3>About Me</h3>
    <p>Hello! I'm a web developer with a love for creating beautiful and functional websites. I specialize in front-end and back-end development, always striving to deliver high-quality solutions.</p>
  </section>

  <section id="skills" class="skills">
    <h3>Skills</h3>
    <ul>
      <li>HTML</li>
      <li>CSS</li>
      <li>JavaScript</li>
      <li>PHP</li>
      <li>Laravel</li>
      <li>React</li>
    </ul>
  </section>

  <section id="projects" class="projects">
    <h3>Projects</h3>
    <div class="project">
      <h4>Project 1</h4>
      <p>A responsive web application built with Laravel and Vue.js.</p>
    </div>
    <div class="project">
      <h4>Project 2</h4>
      <p>An e-commerce site with payment integration.</p>
    </div>
    <div class="project">
      <h4>Project 3</h4>
      <p>A portfolio website showcasing creative designs.</p>
    </div>
  </section>

  <section id="contact" class="contact">
    <h3>Contact Me</h3>
    <form action="#" method="post">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </section>

  <footer>
    <p>&copy; 2023 My Portfolio. All rights reserved.</p>
  </footer>

</body>
</html>
