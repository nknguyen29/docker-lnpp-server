
            <?php 
                echo "<h1>Deux fois deux</h1>";
                echo '<table border="1">
                    <tr>
                      <th>Numéro</th>
                      <th>Fois</th>
                      <th>Résultat</th>
                    </tr>';
                for ($i=1;$i<10; $i++) {
                  echo '<tr>';
                  echo '<td>2</td>';
                  echo "<td>$i</td>";
                  $result = 2*$i;
                  echo "<td>$result</td>";
                  echo '</tr>';
                }       
                echo '</table>';
            ?>
