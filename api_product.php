<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <div class="products" id="productcontainer"></div>
<script>

// async function fetchproducts(){
// try {
//     const response = await fetch("api/products/get.php");

//     if(!response.ok){
//         throw new Error("Error Processing Request");
//     }

//     const products = await response.json();
//     // console.log(products);
//     const container = document.getElementById("productcontainer");
//       products.forEach(product => {
//         const div = document.createElement("div");
//         div.className = "product";
//           const img = document.createElement("img");
//           img.src = `img/${product.image}`;
//           img.alt = product.name;

//           const name = document.createElement("p");
//           name.textContent = product.name;

//    []       const price = document.createElement("p");
//           price.textContent = `${product.price} USD`;

//           div.appendChild(img);
//           div.appendChild(name);
//           div.appendChild(price);
//         container.appendChild(div);
//       });
// } catch (error) {
//     //throw $th;
//     console.error("Error: " , error.message);
// }
// }
// fetchproducts();

    fetch("api/products/get.php")
    .then(res => res.json())
    .then(data => {
      const container = document.getElementById("productcontainer");
      data.forEach(product => {
        const div = document.createElement("div");
        div.className = "product";
        div.innerHTML = ` 
        <img src="img/${product.image}" alt="${product.name}">
          <p>${product.name}</p>
          <p>${product.price} USD</p>`;
        container.appendChild(div);
      });
    })
    .catch(err => console.error("Error loading products:", err));



</script>
</body>
</html>
