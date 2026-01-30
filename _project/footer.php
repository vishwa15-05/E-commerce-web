<style>
.about { background-color: #F5F5F5; border-top: 1px solid #e4c4c4; }
        footer { background-color: #1E3A5F; color: #CFA15A; padding: 30px; text-align: center; }
		#output {
		  margin-top: 15px;
		  font-size: 14px;
		  font-family: Times new roman, sans-serif;
		  background-color: white;
		  color: black;
		  padding: 10px;
		  border-radius: 5px;
		}
</style>
<footer>
    
    <p>Follow us on Instagram & Facebook</p>
    <button id="mail"> ✉ </button> 
    <button id="number"> 📞</button> 
    <button id="insta"> 📷 </button>
    <p>© 2025 PV ethnicwears. All rights reserved.</p>
    <div id="output"></div>
</footer>
	<script>
    document.getElementById('mail').addEventListener('click', function() {
      document.getElementById('output').textContent = 'Email: pvethnic1115@gmail.com';
    });

    document.getElementById('number').addEventListener('click', function() {
      document.getElementById('output').textContent = 'Phone: +91 9099715125';
    });

    document.getElementById('insta').addEventListener('click', function() {
      document.getElementById('output').textContent = 'Instagram: @pv_ethnic';
    });
  </script>