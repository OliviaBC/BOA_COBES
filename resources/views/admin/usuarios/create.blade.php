{{-- Certifique-se de que o input tenha o id="rf" --}}
<input type="text" id="rf" name="rf" ... >

<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-masker/1.2.0/vanilla-masker.min.js"></script>
<script>
    // Se o seu padrão é com ponto no final (999.999.9)
    VMasker(document.querySelector("#rf")).maskPattern("999.999.9");
</script>