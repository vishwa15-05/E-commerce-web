<head>
    <title>PV ethnicwears</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #F5F5F5;
            color: #1A1A1A;
        }
        header {
            background: #1E3A5F;
            padding: 20px 0;
            text-align: center;
        }
        header h1 {
            font-size: 48px;
            margin: 0;
            color: white;
            text-shadow: 2px 2px #1E3A5F;
            animation: flipSlideIn 2.5s ease-out forwards;
        }
        nav {
            background-color: #ADD8E6;
            display: flex;
            justify-content: center;
            gap: 30px;
            padding: 15px;
            font-size: 18px;
        }
        nav a, select {
            color: #ADD8E6;
            text-decoration: none;
            font-weight: bold;
        }
        section {
            padding: 40px;
            text-align: center;
        }
        .hero {
			background-size: cover;
			color: red;
			<!--height: 300px;-->
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 32px;
		}
        .category-grid {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .category-box {
			
            background-color: #fef3e7;
            padding: 20px;
            border-radius: 8px;
            width: 200px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .category-box:hover {
            transform: scale(1.05);
        }
		.category-box a {
			text-decoration: none; 
			color: inherit;                
		}
        .testimonials, .about, .features {
            background-color: #F5F5F5;
            border-top: 1px solid #e4c4c4;
        }
		.featured{
			text-align:center;
		}
		.reasons-list{
			display: inline-block;
			text-align: left;
			padding: 0;
			list-style: none;
		}
		.reasons-list li{
			margin-bottom: 10px;
		}
		.checkmark{
			margin-right: 10px;
		}
		@keyframes flipSlideIn {
			  0% {
				transform: rotateX(-90deg) translateY(-50px);
				opacity: 0;
			  }
			  50% {
				transform: rotateX(20deg) translateY(10px);
				opacity: 0.6;
			  }
			  100% {
				transform: rotateX(0deg) translateY(0);
				opacity: 1;
			}
		}
		.menu-bar {
			background-color: #ADD8E6;
			padding: 15px 0;
		}
		.menu-bar ul {
			list-style: none;
			margin: 0;
			padding: 0;
			display: flex;
			justify-content: center;
			gap: 30px;
		}
		.menu-bar li {
			position: relative;
		}
		.menu-bar ul li a {
			text-decoration: none;
			font-weight: bold;
			color: #1E3A5F;
			font-size: 18px;
			padding: 10px 15px;
			display: block;
			transition: color 0.3s;
		}
		.menu-bar ul li a:hover {
			color: #b44242;
		}
		/* Dropdown Menu */
		.dropdown-content {
			display: none;
			position: absolute;
			top: 100%;
			left: 0;
			background-color: #fffaf4;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
			min-width: 180px;
			z-index: 1000;
			flex-direction: column;
			padding: 0;
		}
		.dropdown-content li {
			border-bottom: 1px solid #f1dede;
		}
		.dropdown-content li:last-child {
			border-bottom: none;
		}
		.dropdown-content li a {
			font-size: 16px;
			padding: 10px;
		}
		/* Show on hover */
		.dropdown:hover .dropdown-content {
			display: block;
		}
		/* Hide dropdown by default */
		.menu-bar .dropdown-content {
			display: none;
			position: absolute;
			top: 100%;
			left: 0;
			background-color: #fffaf4;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
			min-width: 180px;
			z-index: 1000;
			flex-direction: column;
			padding: 0;
		}
		/* Show dropdown on hover */
		.menu-bar .dropdown:hover .dropdown-content {
			display: block;
		}
		 button.hover {
		  font-size: 24px;
		  margin: 5px;
		  padding: 10px;
		  cursor: pointer;
		  background-color: white;
		  transition: color 0.3s;
		 }
		.photo-gallery {
		  display: flex;
		  justify-content: center;
		  gap: 20px;
		  padding: 20px;
		  flex-wrap: wrap;
		}
		.photo-column {
		  display: flex;
		  flex-direction: row;
		  gap: 15px;
		}
		.photo-column img {
		  width: 300px; /* adjust as needed */
		  height: auto;
		  border-radius: 10px;
		  object-fit: cover;
		  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
		  transition: transform 0.3s ease;
		}
		.photo-column img:hover {
		  transform: scale(1.05);
		}
  </style>
    </style>
</head>
	<header>
        <h1>PV ethnicwears</h1>
    </header>

	<nav class="menu-bar">
  <ul>
    <li><a href="main_form.php">Home</a></li>

    <!-- Shop Dropdown -->
    <li class="dropdown">
      <a href="#">Shop</a>
      <ul class="dropdown-content">
        <li><a href="mens.php">Men's Wear</a></li><br>
        <li><a href="womens.php">Women's Wear</a></li><br>
        <li><a href="new_arrivals.php">New Arrivals</a></li>
		
      </ul>
    </li>

    <!-- Festival Dropdown -->
    <li class="dropdown">
      <a href="#">Festival Collection </a>
      <ul class="dropdown-content">
        <li><a href="diwali.php">Diwali</a></li><br>
        <li><a href="navratri.php">Navratri</a></li><br>
        <li><a href="holi.php">Holi</a></li><br>
        <li><a href="eid.php">Eid</a></li><br>
      </ul>
    </li>
	<li><a href="#style-guide">Style Guide</a></li>
<li><a href="#about">About</a></li>

    
  </ul>
</nav>
