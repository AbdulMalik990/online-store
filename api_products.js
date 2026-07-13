async function fetchproducts(){
try {
    const response = await fetch("api/products/get.php");

    if(!response.ok){
        throw new Error("Error Processing Request");
    }

    const products = await response.json();
    // console.log(products);
    const container = document.getElementById("productcontainer");
      products.forEach(product => {
        const div = document.createElement("div");
        div.className = "product";
          const img = document.createElement("img");
          img.src = `img/${product.image}`;
          img.alt = product.name;

          const name = document.createElement("p");
          name.textContent = product.name;

          const price = document.createElement("p");
          price.textContent = `${product.price} USD`;

          div.appendChild(img);
          div.appendChild(name);
          div.appendChild(price);
        container.appendChild(div);
      });
} catch (error) {
    //throw $th;
    console.error("Error: " , error.message);
}
}
fetchproducts();