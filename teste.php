<button onclick="enviar()">Testar Favorito</button>

<script>
function enviar() {
  fetch("add_favorite.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      user: "heve",
      book_id: "livro987",
      title: "Novo Livro",
      author: "Autora Nova",
      cover: "https://via.placeholder.com/128x190",
      genre: "Fantasia"
    })
  })
  .then(res => res.text())
  .then(msg => {
    console.log("Resposta do servidor:", msg);
    document.body.innerHTML += "<pre>" + msg + "</pre>";
  })
  .catch(err => console.error("Erro:", err));
}
</script>
