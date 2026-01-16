<h1>Galerija projekata</h1>
<p>Pregled fotografija s naših studentskih projekata i aktivnosti.</p>

<div class="gallery" style="display:flex; flex-wrap: wrap; gap: 10px;">
    <?php
    for ($i = 1; $i <= 10; $i++) {
        echo '<figure style="flex: 1 1 30%; text-align:center;">';
        echo '<a href="images/slika'.$i.'.jpg" target="_blank">';
        echo '<img src="images/slika'.$i.'.jpg" alt="Slika '.$i.'" style="width:100%; height:auto;">';
        echo '</a>';
        echo '<figcaption>Opis slike '.$i.'</figcaption>';
        echo '</figure>';
    }
    ?>
</div>
