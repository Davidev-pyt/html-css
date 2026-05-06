<html>
    <body>
        <?php
        $notas = [6.6, 8.4, 9.2, 5.0, 7.8, 5.1, 7.7, 8.0, 6.5, 9.0];
        $soma = 0;
        foreach ($notas as $i) {
            $soma += $i;
        }
        $media == $soma / 10;
        if ($media < 6.0) {
            echo "Média da turma> $media. reprovado estude mais";
        }
        elseif ($media == 6.0) {
            echo "Média da turma> $media. aprovado por pouco";
        }
        else {
            echo "Média da turma> $media. aprovado parabéns";
        }
        ?>
    </body>
</html>