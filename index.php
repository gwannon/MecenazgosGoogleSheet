<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/inc.php';

$plataformas = ['www.verkami.com', 'www.backerkit.com', 'www.kickstarter.com', 'gamefound.com', 'crowdfundr.com'];

if(!isset($_REQUEST['log']) || $_REQUEST['log'] != 'no') registerLog("Mecenazgos");

if(!isset($_REQUEST['log'])) loadCache();

$inocentada = "28/12/2026";

ob_start();

$stats = [];
$csv = "TÍTULO,EDITORIAL,URL,MECENAZGO CONSEGUIDO,ULTIMA ACTUALIZACION,ENTREGA OFICIAL,ENTREGA FINAL,DIAS DE RETRASO,TIPO,¿HAN DADO FECHA DE ENTREGA OFICIAL?\n";
$entiempo = [];
$entregadosanuales = [];
$lanzadosanuales = [];
$res = accessSheet(); ?>
<!doctype html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mecenazgos y preventas de juegos de rol en España - Actualizado a <?php echo UPDATE_DATE; ?></title>
    <meta charset="UTF-8" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=VT323&display=swap" rel="stylesheet">
    <link rel="canonical" href="https://gwannon.com/mecenazgos/" />
    <meta name="description" content="Estado de los mecenazgos y preventas de editoriales españolas de juegos de rol. Actualizado a <?php echo UPDATE_DATE; ?>.">
    <meta property="og:title" content="Mecenazgos y preventas de juegos de rol en España - Actualizado a <?php echo UPDATE_DATE; ?>">
    <meta property="og:description" content="Estado de los mecenazgos y preventas de editoriales españolas de juegos de rol. Actualizado a <?php echo UPDATE_DATE; ?>.">
    <meta property="og:url" content="https://gwannon.com/mecenazgos/" />
</head>
<body>
    <a href="#" class="accesible" title="Contraste ACTIVAR/DESACTIVAR">◐</a>
    <h1>Mecenazgos y preventas de juegos de rol</h1>
    <p>Este <b>listado de mecenazgos y preventas de juegos de rol de España</b> está pensado para ayudar a ver el estado de estos y ver si puedes fiarte o no de una editorial a la hora de meter dinero en uno de sus proyectos.</p>
    <p>La fecha de entrega oficial se calcula a usando el último día posible del rango que da la editorial. Por ejemplo, si una editorial dice que la entrega será el tercer trimestre de 2026, la fecha de entrega oficial será el 30/09/2026. La fecha del mecenazgo conseguido es la fecha en que consiguió el objetivo del mecenazgo, no la fecha de finalización del mecenazgo o preventa.</p>
    <p>La fecha de entrega es la fecha de entrega del material físico, a no ser que sea un producto digital, en ese caso, será la fecha de entrega del PDF.</p>
    <p>Aunque legalmente todo son preventas, se considera preventa a las campañas hechas en la propia web de la editorial y mecenazgo a las que se hacen en plataformas de mecenazgo. No se tiene en cuenta si la editorial lo llama de una manera u otra.</p> 
    <p>Para que una editorial tenga su propio botón de filtrado debe tener al menos dos mecenazgos o preventas.</p>
    <p>En las preventas, siempre que ha sido posible, se ha enlazado a la versión de la <b>webs de los proyectos guardadas en archive.org</b> para tener una versión fiable y que las editoriales no puedan editar a su gusto. En las preventas sin fecha de entrega se ha optado por considerar la fecha de entrega un año más tarde del fin de la preventa. En caso de no fijar una fecha de fin de la preventa se toma la fecha del inicio.</p> 
    <p>Si quieres hacer tus propios calculos y estadísticas, puedes bajarte una versión en <a href="/mecenazgos/mecenazgos.csv">formato csv</a>.</p>
    <p style="border: 1px solid var(--main-color); padding: 5px;">Esta web refleja información de mecenazgos y preventas de juegos de rol. No refleja mecenazgos y preventas de libros de ficción, juegos de mesa, wargames, figuras, etc. Eso quiere decir que el número de mecenazgos entregados o pendientes de entregar no representa el total de proyectos de una editorial. Esta web puede reflejar que una editorial tiene pendientes de entregar 3 proyectos roleros, pero en la realidad podrían ser muchos más los proyectos pendientes de entregar porque son juegos de mesa, wargames, etc.</p>
    <h2><u>Última actualización:</u> <?php echo UPDATE_DATE; ?></h2>
    <p>Trataré de actualizarlo quincenalmente e iré modificando la fecha cuando haga actualizaciones.</p>
    <hr/>
    <p><a href="#stats" class="button">Ver valoraciones de las editoriales</a> <a href="#charts" class="button">Gráficos</a> <a href="#enretraso" class="button">Ver mecenazgos que caducan pronto</a> <a href="/mecenazgos/mecenazgos.csv" class="button">Descargar en formato CSV (Excel)</a></p>
    <h2>Estados de los mecenazgos y su significado:</h2>
    <ul>
        <li><b>Retrasado:</b> Se ha entregado más tarde de la fecha oficial de entrega o ha pasado la fecha de entrega oficial y todavía no se ha entregado.</li>
        <li><b>En tiempo:</b> No ha pasado la fecha de entrega oficial o se ha entregado antes de la fecha de entrega oficial.</li>
        <li><b>Pendiente de entregar:</b> No se ha entregado todavía.</li>
        <li><b>Entregado:</b> Ha sido entregado, independientemente de si se ha hecho a tiempo o no.</li>
        <li><b>Entregado a tiempo:</b> Se ha entregado y antes de la fecha oficial de entrega.</li>
        <li><b>Sin actualizar:</b> Mecenazgos con más de 45 días sin actualizaciones.</li>
        <li style="background-color: #D3AF37; color: black;"><b>Mecenazgos de oro:</b> Mecenazgos que hacen donaciones a ONG, tienen como metas pagar más a sus escritores, ilustradores, traductores, etc.</li>
    </ul>
    <div id="buttons">
        <div id="filters">
            <div>
                <h4>Estados</h4>
                <select id="select-estado">
                    <option value="" selected="selected">Ver todos</option>
                    <option value="retrasado">Retrasados</option>
                    <option value="entiempo">En tiempo</option>
                    <option value="sinentregar">Pendiente de entregar</option>
                    <option value="sinentregarretrasado">Pendiente de entregar y retrasado</option>
                    <option value="entregado">Entregado</option>
                    <option value="entregadoatiempo">Entregado a tiempo</option>
                    <option value="sinactualizar">Sin actualizar</option>
                    <option value="social">Mecenazgos de oro</option>
                </select>
            </div>
            <div>
                <h4>Tipo</h4>
                <select id="select-tipo">
                    <option value="" selected="selected">Ver todos</option>
                    <option value="mecenazgo">Solo mecenazgos</option>
                    <option value="preventa">Solo preventas</option>
                </select>
            </div>
            <div>
                <h4>Editoriales</h4>
                <select id="select-editorial">
                    <option value="" selected="selected">Ver todas</option>
                    <?php $menu = [];
                    foreach ($res as $key => $proyecto) {
                        $editorial = $proyecto[0]['formattedValue'];
                        if (!isset($menu[$editorial])) $menu[$editorial] = 0;
                        $menu[$editorial]++;
                    }
                    ksort($menu);
                    foreach ($menu as $key => $items) {
                        if ($items >= 2) { ?>
                            <option value="<?php echo custom_sanitize_title($key); ?>"><?php echo $key; ?></option>
                        <?php }
                    } ?>
                </select>
            </div>
            <div>
                <h4>Ordenar por</h4>
                <select id="select-ordenar">
                    <option value="name" selected="selected">Nombre</option>
                    <option value="days">Dias de retraso ⇩</option>
                    <option value="daysasc">Dias de retraso ⇧</option>
                    <option value="oficialdate">Fecha de entrega oficial ⇩</option>
                    <option value="oficialdateasc">Fecha de entrega oficial ⇧</option>
                </select>
            </div>
        </div>
    </div>
    <div class="grid">
        <?php foreach ($res as $key => $proyecto) {
            if ($key > 0) {
                $clases = [];

                //Datos
                $editorial = $proyecto[0]['formattedValue'];
                $clases[] = custom_sanitize_title($editorial);
                $titulo = $proyecto[1]['formattedValue'];
                $sanitize_titulo = custom_sanitize_title($titulo);
                $url = $proyecto[2]['formattedValue'];
                $parse = parse_url($url);
                $plataforma = $parse['host'];
                $image = $proyecto[3]['formattedValue'];
                $sinentregaoficial = ($proyecto[8]['formattedValue'] == 'TRUE' ? true : false);
                $social = (isset($proyecto[9]['formattedValue']) && $proyecto[9]['formattedValue'] != '' ? $proyecto[9]['formattedValue'] : false);

                if(in_array($plataforma, $plataformas)) { $is_preventa = false; $clases[] = "mecenazgo"; }
                else { $is_preventa = true; $clases[] = "preventa"; }

                if(date("d/m/Y") == $inocentada && $editorial == 'Shadowlands' && $proyecto[7]['formattedValue'] == "") {
                  $proyecto[7]['formattedValue'] = $inocentada;
                }

                //Fechas
                $fecha_mecenazgo_conseguido = transformDate($proyecto[4]['formattedValue']);
                $fecha_ultima_actualizacion = transformDate($proyecto[5]['formattedValue']);
                $fecha_entrega_oficial = transformDate($proyecto[6]['formattedValue']);
                $fecha_final = (isset($proyecto[7]['formattedValue']) && $proyecto[7]['formattedValue'] != '' ? transformDate($proyecto[7]['formattedValue']) : "PENDIENTE");




                if ($fecha_mecenazgo_conseguido != '') {
                    $temp = new DateTime($fecha_mecenazgo_conseguido);
                    $year = $temp->format('Y');
                   $lanzadosanuales[$year] = (isset($lanzadosanuales[$year]) ? $lanzadosanuales[$year] + 1 : 1);
                }


                if ($fecha_final != "PENDIENTE") {
                    $temp = new DateTime($fecha_final);
                    $year = $temp->format('Y');
                    $entregadosanuales[$year] = (isset($entregadosanuales[$year]) ? $entregadosanuales[$year] + 1 : 1);
                }


                //Pasada la fecha de entrega oficial
                if ($fecha_final != "PENDIENTE") $ahora = new DateTime($fecha_final);
                else $ahora = new DateTime("now");
                $entrega = new DateTime($fecha_entrega_oficial);
                if ($entrega < $ahora) {
                    $clases[] = "retrasado";
                    $interval = $entrega->diff($ahora);
                    $dias_retraso = $interval->days;
                } else {
                    $clases[] = "entiempo";
                    $dias_retraso = 0;
                    if (isset($proyecto[7]['formattedValue']) && $proyecto[7]['formattedValue'] != '') $clases[] = "entregadoatiempo";
                }

                $ahora = new DateTime("now");
                if($entrega > $ahora && $fecha_final == 'PENDIENTE') {
                    $entiempo[] = [
                      "fecha" => $entrega,
                      "titulo" => $titulo,
                      "url" => $url,
                      "editorial" => $editorial
                    ];
                }

                if (isset($proyecto[7]['formattedValue']) && !preg_match("/([0-9]{2})\/([0-9]{2})\/([0-9]{4})/", $proyecto[7]['formattedValue'])) $clases[] = 'sinentregar';
                else $clases[] = 'entregado'; 
                
                $dias_ultima_actualizacion = 0;
                if (isset($fecha_ultima_actualizacion) && $fecha_ultima_actualizacion != '') {
                  $ultima_actualizacion = new DateTime($fecha_ultima_actualizacion);
                  $interval = $ultima_actualizacion->diff($ahora);
                  $dias_ultima_actualizacion = $interval->days;
                  if($dias_ultima_actualizacion > 45 && in_array("sinentregar", $clases)) $clases[] = 'sinactualizar';
                  else $dias_ultima_actualizacion = 0;
                } 

                if($social) $clases[] = 'social'; 
                
                
                if( in_array("retrasado", $clases) && in_array("sinentregar", $clases)) $clases[] = 'sinentregarretrasado';
                ?>
                <div class="element-item <?php echo implode(" ", $clases); ?>">
                    <div><img src="<?php echo ($image != '' ? $image : "https://dummyimage.com/600x400/000/fff&text=" . urlencode($titulo)); ?>" alt="<?= $titulo ?>" /></div>
                    <h2><a href="<?= $url ?>" target="_blank"><?= $titulo ?></a></h2>
                    <h3><?= $editorial ?></h3>
                    <p><b><?php echo ($is_preventa ? "Preventa conseguida" : "Mecenazgo conseguido"); ?>:</b> <?php echo $fecha_mecenazgo_conseguido; ?></p>
                    <p>
                      <b>Última actualización:</b> <?php echo $fecha_ultima_actualizacion; ?>
                      <?php if($dias_ultima_actualizacion > 30 && in_array("sinentregar", $clases)) { ?>
                        -> Hace <?php echo $dias_ultima_actualizacion; ?> días desde la última actualización del mecenazgo 
                      <?php } ?>
                    </p>
                    <p><b>Entrega oficial:</b> <span class="oficialdate"><?php echo $fecha_entrega_oficial; ?></span></p>
                    <?php if($sinentregaoficial) { ?>
                        <p style="background-color: #a50000; padding: 3px 10px;">La editorial NO ha especificado una fecha oficial de entrega y se ha optado por dar un año de margen desde la finalización de la preventa. Aun así, si no se especifica la fecha de entrega, se considera que el plazo de entrega es de 30 días (<a href="https://bsky.app/profile/facua.org/post/3mya25dax6227" target="_blank">Fuente @Facua</a>). Tenlo en cuenta a la hora de valorar si se ha entregado a tiempo o no.</p>
                    <?php } ?>
                    <?php if($social) { ?>
                        <p style="background-color: #887b3f; padding: 3px 10px; font-size: 20px;"><?php echo $social; ?></p>
                    <?php } ?>
                    <p><b>Entrega:</b> <span class="date"><?php echo $fecha_final; ?></span></p>
                    <p class="name"><?php echo $sanitize_titulo; ?></p>
                    <p><b>Días de retraso:</b> <span class="days"><?php echo $dias_retraso; ?></span></p>
                </div>
                <?php 
                
                $csv .= '"'.addslashes($titulo).'",'.
                '"'.addslashes($editorial).'",'.
                '"'.$url.'",'.
                '"'.$fecha_mecenazgo_conseguido.'",'.
                '"'.$fecha_ultima_actualizacion.'",'.
                '"'.$fecha_entrega_oficial.'",'.
                '"'.$fecha_final.'",'.
                '"'.$dias_retraso.'",'.
                '"'.($is_preventa ? "Preventa" : "Mecenazgo").'",'.
                '"'.($sinentregaoficial ? "NO" : "SI").'",'.
                "\n";
                
                //Datos editoriales
                if (!isset($stats[$editorial])) {
                  $stats[$editorial] = [
                    'proyectos' => 0,
                    'sin_entregar' => 0,
                    'entregados' => 0,
                    'entregados_a_tiempo' => 0,
                    'entregados_tarde' => 0,
                    'dias_retraso' => 0,
                    'dias_retraso_pendientes' => 0,
                    'sin_entregar_pero_a_tiempo' => 0,
                    'sin_entregar_y_retrasado' => 0,
                    'max_retraso' => 0,
                    'plataformas' => [],
                    'tiene_preventas' => 0,
                    'tiene_preventas_sin_entregar' => 0,
                    'ultima_entrega' => '',
                    'proyectos_sin_fecha_entrega' => 0,
                    'proyectos_sin_actualizar' => 0,
                    'dias_max_sin_actualizar' => 0,
                    'social' => 0
                  ];
                }
                $stats[$editorial]['proyectos']++;
                if (in_array('sinentregar', $clases)) $stats[$editorial]['sin_entregar']++;
                if (in_array('entregado', $clases)) $stats[$editorial]['entregados']++;
                if (in_array('entregado', $clases)) {
                  if($stats[$editorial]['ultima_entrega'] == '' && $fecha_final != "PENDIENTE") {
                    $stats[$editorial]['ultima_entrega'] = $fecha_final;
                  } else if($fecha_final != "PENDIENTE") {
                    $ultima_entrega = new DateTime($stats[$editorial]['ultima_entrega']);
                    $temp_fecha_final = new DateTime($fecha_final);
                    if($temp_fecha_final > $ultima_entrega) $stats[$editorial]['ultima_entrega'] = $fecha_final;
                  }
                }
                if (in_array('social', $clases)) $stats[$editorial]['social']++;
                if($dias_ultima_actualizacion > $stats[$editorial]['dias_max_sin_actualizar']) $stats[$editorial]['dias_max_sin_actualizar'] = $dias_ultima_actualizacion;

                if (in_array('entregadoatiempo', $clases)) $stats[$editorial]['entregados_a_tiempo']++;
                if (in_array('entregado', $clases) && in_array('retrasado', $clases)) $stats[$editorial]['entregados_tarde']++;
                if (in_array('sinentregar', $clases) && in_array('entiempo', $clases)) $stats[$editorial]['sin_entregar_pero_a_tiempo']++;
		        if (in_array('sinentregar', $clases) && in_array('retrasado', $clases)) $stats[$editorial]['sin_entregar_y_retrasado']++;
                $stats[$editorial]['dias_retraso'] = $stats[$editorial]['dias_retraso'] + $dias_retraso;
                if (in_array('sinentregar', $clases)) $stats[$editorial]['dias_retraso_pendientes'] = $stats[$editorial]['dias_retraso_pendientes'] + $dias_retraso;
                if ($dias_retraso > $stats[$editorial]['max_retraso']) $stats[$editorial]['max_retraso'] = $dias_retraso;
                if(in_array('sinentregar', $clases) && !in_array($plataforma, $stats[$editorial]['plataformas']) && in_array($plataforma, $plataformas)) $stats[$editorial]['plataformas'][] = $plataforma;
                if($is_preventa) $stats[$editorial]['tiene_preventas'] = 1;
                if($is_preventa && in_array('sinentregar', $clases)) $stats[$editorial]['tiene_preventas_sin_entregar'] = 1;
                if($sinentregaoficial) $stats[$editorial]['proyectos_sin_fecha_entrega']++;
                if (in_array('sinactualizar', $clases)) $stats[$editorial]['proyectos_sin_actualizar']++;
            }
        } ?>
    </div>
<!--
--- DATOS CHULOS PARA LOS QUE OS GUSTA MIRAR HTML A PELO ---
------------------------------------------------------------

Lanzados:
<?php ksort($lanzadosanuales); print_r ($lanzadosanuales); ?>
Entregados:                         
<?php ksort($entregadosanuales); print_r ($entregadosanuales); ?>
-->
    <h2 id="stats">Valoración de editoriales de juegos de rol al hacer mecenazgos y preventas</h2>
    <div>
        <table>
            <thead>
                <tr>
                  <th>Editorial</th>
                  <th>Estrellas y calaveras</th>
                  <th>Nº proyectos/Sin entregar/Entregados</th>
                  <th>Proyectos sin entregar,<br />pero aun en tiempo</th>
                  <th>Proyectos sin entregar y retrasados</th>
                  <th>Proyectos entregados a tiempo</th>
                  <th>Proyectos entregados tarde</th>
                  <th>Días de retraso medio</th>
                  <th>Acumulado de días de retraso</th>
                  <th>Acumulado de días de retraso de proyectos pendientes</th>
                  <th>Máximo días de retraso</th>
                  <th>Nª de plataformas de mecenazgo usadas en proyectos sin entregar</th>
                  <th>Fecha última entrega de un mecenazgo</th>
                  <th>Proyectos sin fecha de entrega oficial</th>
                  <th>Proyectos con más de 45 días sin actualizaciones</th>
                  <th>Mecenazgos de oro</th>
                </tr>
            </thead>
            <tbody>
                <?php ksort($stats);

                $csv .="\n\nEDITORIAL,ESTRELLAS,Nº PROYECTOS,PROYECTOS SIN ENTREGAR,\"PROYECTOS SIN ENTREGAR, PERO AUN EN TIEMPO\",PROYECTOS SIN ENTREGAR Y RETRASADOS,PROYECTOS ENTREGADOS,PROYECTOS ENTREGADOS A TIEMPO,PROYECTOS ENTREGADOS TARDE,DÍAS DE RETRASO MEDIO,ACUMULADO DE DÍAS DE RETRASO,ACUMULADO DE DÍAS DE RETRASO DE PROYECTOS PENDIENTES,MÁXIMO DÍAS DE RETRASO,Nª DE PLATAFORMAS DE MECENAZGO USADAS,FECHA ÚLTIMA ENTREGA,PROYECTOS SIN FECHA DE ENTREGA OFICIAL,PROYECTOS CON MÁS DE 30 DÍAS SIN ACTUALIZACIONES\n";

                //echo "<!-- "; print_r ($stats); echo " -->";
                $charts = [];
                foreach ($stats as $nombre => $editorial) { if ($editorial['proyectos'] > 1) { 
                    if($editorial['proyectos'] >= 5) { $charts[] = [
                        'nombre' => $nombre,
                        'entregados_a_tiempo' => $editorial['entregados_a_tiempo'],
                        'entregados_tarde' => $editorial['entregados_tarde'],
                        'sin_entregar_pero_a_tiempo' => $editorial['sin_entregar_pero_a_tiempo'],
                        'sin_entregar_y_retrasado' => $editorial['sin_entregar_y_retrasado'],
                        'dias_retraso_pendientes' => $editorial['dias_retraso_pendientes'],
                        'media_dias_retraso' => floor(($editorial['dias_retraso'] / $editorial['proyectos'])),
                        'max_retraso' => $editorial['max_retraso']
                    ]; } ?>
                    <tr>
                        <th><?php echo $nombre;  ?></th>
                        <td style="text-align: left;">
                            <span class="stars-<?php $stars = getStars($editorial); echo $stars; ?>"><?php echo $stars; ?> estrellas</span>    
                            <span class="skulls-<?php $skulls = getSkulls($editorial); echo $skulls; ?>"><?php echo $skulls; ?> calaveras</span>
                            <?php getJSONSchema($stars, $nombre); ?>
                        </td>
                        <td>
                          <?php echo $editorial['proyectos']; ?>/<?php echo $editorial['sin_entregar']; ?>/<?php echo $editorial['entregados']; ?>
                          <?php echo ($editorial['proyectos'] >= 5 && ($editorial['entregados'] * 3) <= $editorial['sin_entregar'] ? "<span class='skull' title='Tener el triple de proyecto sin entregar que entregados.'>☠</span>" : ""); ?>
                        </td>
                        <td><?php echo $editorial['sin_entregar_pero_a_tiempo']; ?></td>
                        <td><?php echo $editorial['sin_entregar_y_retrasado']; ?></td>
                        <td>
                            <?php echo $editorial['entregados_a_tiempo']; ?>
                            <?php echo ($editorial['proyectos'] >= 5 && $editorial['entregados'] >= 5 && $editorial['entregados_a_tiempo'] == 0 ? "<span class='skull' title='Tener 5 o más proyectos entregados y ninguno entregado a tiempo.'>☠</span>" : ""); ?>
                        </td>
                        <td><?php echo $editorial['entregados_tarde']; ?></td>
                        <td>
                            <?php echo floor(($editorial['dias_retraso'] / $editorial['proyectos'])); ?>
                            <?php echo ($editorial['proyectos'] >= 5 && floor(($editorial['dias_retraso'] / $editorial['proyectos'])) > 365 ? "<span class='skull' title='La media de retraso es mayor de 1 año (365 días).'>☠</span>" : ""); ?>
                        </td>
                        <td><?php echo $editorial['dias_retraso']; ?> </td>
                        <td>
                          <?php echo $editorial['dias_retraso_pendientes']; ?>
                          <?php echo ($editorial['proyectos'] >= 5 && $editorial['dias_retraso_pendientes'] >= 730 ? "<span class='skull' title='Acumular más de 2 años de retrasos en proyectos pendientess de entregar.'>☠</span>" : ""); ?>
                        </td>
                        <td><?php echo $editorial['max_retraso']; ?><?php echo ($editorial['proyectos'] >= 5 && $editorial['max_retraso'] > 730 ? "<span class='skull' title='Al menos un mecenazgo que tiene un retraso superior a 2 años (730 días).'>☠</span>" : ""); ?></td>
                        <td>
                            <?php echo (count($editorial['plataformas']) + $editorial['tiene_preventas_sin_entregar']); ?>
                            <!-- <?php echo implode(", ", $editorial['plataformas']); ?> -->
                            <?php echo ($editorial['proyectos'] >= 5 && (count($editorial['plataformas']) + $editorial['tiene_preventas_sin_entregar']) >= 4 ? "<span class='skull' title='Usar para proyectos sin entregar más de 3 plataformas de crowdfunding, incluida tu web para las preventas.'>☠</span>" : ""); ?>
                        </td>
                        <td><?php echo $editorial['ultima_entrega']; ?></td>
                        <td>
                          <?php echo $editorial['proyectos_sin_fecha_entrega']; ?>
                      
                          <?php echo ($editorial['proyectos'] >= 5 && $editorial['proyectos_sin_fecha_entrega'] >= ($editorial['proyectos'] * 0.25) ? "<span class='skull' title='Un mínimo de un 25% de tus proyectos se han lanzado sin fijar fecha de entrega.'>☠</span>" : ""); ?>
                        </td>
                        <td>
                            <?php echo $editorial['proyectos_sin_actualizar']; ?>
                            <?php echo ($editorial['proyectos'] >= 5 && $editorial['dias_max_sin_actualizar'] >= 180 ? "<span class='skull' title='Tener un proyecto pendiente de entregar con más de 6 meses(180 días) sin haber escrito actualizaciones. Actualmente hay un proyecto que hace ".$editorial['dias_max_sin_actualizar']." días desde su última actualización.'>☠</span>" : ""); ?>
                        </td>
                        <td<?php echo ($editorial['social'] > 0 ? " class='social'" : ""); ?>><?php echo $editorial['social']; ?></td>
                    </tr>
                    <?php 
                        $csv .= '"'.addslashes($nombre).'",'.
                            $stars.','.
                            $editorial['proyectos'].','.
                            $editorial['sin_entregar'].','.
                            $editorial['sin_entregar_pero_a_tiempo'].','.
                            $editorial['sin_entregar_y_retrasado'].','.
                            $editorial['entregados'].','.
                            $editorial['entregados_a_tiempo'].','.
                            $editorial['entregados_tarde'].','.
                            floor(($editorial['dias_retraso'] / $editorial['proyectos'])).','.
                            $editorial['dias_retraso'].','.
                            $editorial['dias_retraso_pendientes'].','.
                            $editorial['max_retraso'].','.
                            (count($editorial['plataformas']) + $editorial['tiene_preventas_sin_entregar']).','.
                            $editorial['ultima_entrega'].','.
                            $editorial['proyectos_sin_fecha_entrega'].','.
                            $editorial['proyectos_sin_actualizar']."\n";
                    } } ?>
            </tbody>
        </table>
    </div>
    <p>Las <b>estrellas (★) de las editoriales de juegos de rol</b> se otorgan mediante la siguiente fórmula.</p>
    <ul>
        <li>Para empezar hay que <b>tener al menos 5 mecenazgos</b> para poder ser evaluado.</li>
        <li>La primera estrella se consigue, si tienes <b>más mecenazgos entregados que sin entregar</b>. Da igual que estén o no retrasados.</li>
        <li>La segunda estrella se da, si al menos <b>un cuarto los entregados se han entregado a tiempo</b>.</li>
        <li>Se da una estrella, si la <b>media de retraso es menor de 3 meses (90 días)</b>.</li>
        <li>Se otorga una estrella, si no hay <b>ningún mecenazgo con un retraso superior a un año (365 días)</b>.</li>
        <li>La última estrella se obtiene, si tienes <b>más mecenazgos entregados que sin entregar y al menos la mitad de tus mecenazgos entregados se han entregado a tiempo</b>.</li>
    </ul>
    <p>Las <b>calaveras (☠) de las editoriales de juegos de rol</b> son toques de atención hacia esa editorial por hacer cosas bastante cuestionables y se otorgan mediante la siguiente formula.</p>
    <ul>
        <li>Para empezar hay que <b>tener al menos 5 mecenazgos</b> para poder recibir calaveras.</li> 
        <li>Se da una calavera, si la <b>media de retraso es mayor de 1 año (365 días)</b>.</li>  
        <li>Se otorga una calavera, si hay <b>al menos un mecenazgo que tiene un retraso superior a 2 años (730 días)</b>.</li>
        <li>Se otorga una calavera, si se <b>acumulan más de 2 años (730 días) de retrasos en proyectos pendientes de entregar</b>.</li>
        <li>Usar <b>para proyectos sin entregar más de 3 plataformas de crowdfunding</b>, incluida tu web para las preventas.</li> 
        <li>Tener 5 o más proyectos entregados y ninguno entregado a tiempo. </li>
        <li>Puedes evitar la calavera anterior no entregando proyectos, así que esta otra calavera es por <b>tener el triple de proyecto sin entregar que entregados</b>.</li>
        <li>Se ha vuelto habitual <b>lanzar proyectos sin fecha de entrega</b>, ya que sin fecha de entrega, nunca se puede entregar tarde. Si tiene 5 proyectos o más y <b>un mínimo de 25% de tus proyectos se han lanzado sin fijar fecha de entrega</b>, se considera una calavera, ya que es importante dar una fecha de entrega en preventas y mecenazgos, aunque sea una estimación.</li>
        <li>Obtienes una nueva calavera si tienes algún proyecto con más de 6 meses (180 días) sin actualizaciones.</li>
    </ul>
    <p> No es incompatible tener estrellas y calaveras. Puedes tener una trayectoria buena de 3 estrellas y tener un proyecto inacabado que haga que tengas alguna calavera, pero no es lo normal.</p>
    <h2 id="charts">Gráficos</h2>
    <p>Solo salen editoriales con 5 o más proyectos. Si pinchas en la leyenda de cada dato, puedes activarla o desactivarla.</p>
    <div class="allcharts">
        <div>
            <h3>Mecenazgos y proyectos</h3>
            <canvas id="pendientes-sin-entregar"></canvas>
        </div>
        <script>
            new Chart(document.getElementById("pendientes-sin-entregar"), {
                type: 'bar',
                data: {
                    labels: ["<?php $temp = []; foreach ($charts as $chart) { $temp[] = $chart['nombre']; } echo implode('", "', $temp); ?>"],
                    datasets: [
                        {
                            label: "Mecenazgos y proyectos entregados a tiempo",
                            data: [<?php $temp = []; foreach ($charts as $chart) { $temp[] = $chart['entregados_a_tiempo']; } echo implode(', ', $temp); ?>]
                        },{
                            label: "Mecenazgos y proyectos entregados con retraso",
                            data: [<?php $temp = []; foreach ($charts as $chart) { $temp[] = $chart['entregados_tarde']; } echo implode(', ', $temp); ?>]
                        },{
                            label: "Mecenazgos y proyectos sin entregar pero en tiempo",
                            data: [<?php $temp = []; foreach ($charts as $chart) { $temp[] = $chart['sin_entregar_pero_a_tiempo']; } echo implode(', ', $temp); ?>]
                        },{
                            label: "Mecenazgos y proyectos sin entregar y retrasados",
                            data: [<?php $temp = []; foreach ($charts as $chart) { $temp[] = $chart['sin_entregar_y_retrasado']; }  echo implode(', ', $temp); ?>]
                        }
                    ]
                },
                options: {
                    scaleShowValues: true,
                    indexAxis: 'y'
                }
            });
        </script>

        <div>
            <h3>Días de retraso</h3>
            <canvas id="dias-retraso-acumulados"></canvas>
        </div>
        <script>
        new Chart(document.getElementById("dias-retraso-acumulados"), {
            type: 'bar',
            data: {
                labels: ["<?php $temp = []; foreach ($charts as $chart) { $temp[] = $chart['nombre']; } echo implode('", "', $temp); ?>"],
                datasets: [
                    {
                        label: "Acumulado de días de retraso de proyectos pendientes de entregar",
                        data: [<?php $temp = []; foreach ($charts as $chart) { $temp[] = $chart['dias_retraso_pendientes']; }  echo implode(', ', $temp); ?>]
                    },{
                        label: "Días de retraso medio",
                        data: [<?php $temp = []; foreach ($charts as $chart) { $temp[] = $chart['media_dias_retraso']; } echo implode(', ', $temp); ?>]
                    },{
                        label: "Máximo de días de retraso en un proyecto",
                        data: [<?php $temp = []; foreach ($charts as $chart) { $temp[] = $chart['max_retraso']; } echo implode(', ', $temp); ?>]
                    }
                ]
            },
            options: {
                scaleShowValues: true,
                indexAxis: 'y'
            }
        });
        </script>
        <div>
            <h3>Pendientes de entregar por editoriales (A tiempo / Retrasado / Total)</h3> 
            <canvas id="titulos-publicados" style="max-width: 600px; width: 100%; margin: auto;"></canvas>
        </div>
        <script>
            new Chart(document.getElementById("titulos-publicados"), {
                type: 'pie',
                data: { 
                    labels: ["<?php 
                      $atiempo = 0;
                      $retrasados = 0;
                      $temp = [];
                      foreach ($charts as $chart) {
                        $atiempo = $atiempo + $chart['sin_entregar_pero_a_tiempo']; 
                        $retrasados = $retrasados + $chart['sin_entregar_y_retrasado']; 
                        $temp[] = $chart['nombre'] . ' ('.$chart['sin_entregar_pero_a_tiempo'].'/'.$chart['sin_entregar_y_retrasado'].'/' . ($chart['sin_entregar_pero_a_tiempo'] + $chart['sin_entregar_y_retrasado']) . ')';
                      }
                      echo implode('", "', $temp); 
                    ?>"],
                    datasets: [{
                        label: 'Títulos pendientes de entregar',
                        data: [<?php 
                          $temp = []; 
                          foreach ($charts as $chart) { 
                            $temp[] = $chart['sin_entregar_pero_a_tiempo']  + $chart['sin_entregar_y_retrasado']; 
                          }  
                          echo implode(', ', $temp); ?>],
                        backgroundColor: [
                            'rgb(255, 0, 0)',
                            'rgb(0, 128, 0)',
                            'rgb(103, 58, 183)',
                            'rgb(255, 165, 0)',
                            'rgb(255, 255, 0)',
                            'rgb(255, 255, 255)',
                            'rgb(255, 0, 165)',
                            'rgb(0, 255, 0)',
                            'rgb(237, 13, 214)',
                            'rgb(80, 229, 255)',
                            'rgb(97, 179, 165)',
                            'rgb(96, 46, 4)',
                            'rgb(214, 232, 53)',
                            'rgb(0, 0, 0)',
                            'rgb(24, 142, 69)'
                        ]
                    }],
                },
                options: {
                    plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'A tiempo: <?php echo $atiempo; ?> | Retrasado: <?php echo $retrasados; ?> | Total: <?php echo $atiempo + $retrasados; ?>',
                        font: {
                            size: 28,
                            family: "VT323"
                        }
                    }
                    }
                }
            });
        </script>
    </div>
    <h2 id="enretraso">Mecenazgos y preventas que entran en retraso próximamente</h2>
    <div>
        <table>
        <thead>
            <tr>
            <th>Producto rolero</th>
            <th>Editorial de juegos de rol</th>
            <th>Fecha de entrega del mecenazgo</th>
            <th>Dias hasta entrar en retraso</th>
            </tr>
        </thead>
        <tbody>
            <?php $ahora = new DateTime("now"); usort($entiempo, 'sortByOrder'); foreach ($entiempo as $retraso) { ?>
                <tr>
                    <td style="text-align: left;"><a href="<?php echo $retraso['url']; ?>"><?php echo $retraso['titulo']; ?></a></td>
                    <td><?php echo $retraso['editorial']; ?></td>
                    <td><?php echo $retraso['fecha']->format('Y/m/d'); ?></td>
                    <td><?php $interval = $retraso['fecha']->diff($ahora); echo $interval->days; ?></td>
                </tr>
            <?php } ?>
        </tbody>
        </table>
    </div>
    <p style="border: 1px solid var(--main-color); padding: 5px;">Si detectas datos desactualizados o crees que falta algún mecenazgo o preventa, puedes ponerte en contacto conmigo a través de <a href="mailto:monclus.jorge+mecenazgos@gmail.com">monclus.jorge@gmail.com</a>. Con una dirección web donde se vea el mecenazgo/preventa y la fecha de entrega oficial y la de entrega final (si la hay) me valdría.</p> 
    <h3>Opiniones, críticas y comentarios sobre la herramienta de mecenazgos y preventas</h3>
    <p>Si quieres saber que opina el público sobre esta herramienta, podéis abrir alguno de estos enlaces. Voy a poner de todos los que encuentre.</p>
    <ul>
        <li>2026/04/02 - <a href="https://bsky.app/profile/gwannon.com/post/3miipzx43hc2w">Bluit original de Gwannon (o sea yo)</a></li> 
        <li>2026/04/09 - <a href="https://roleplus.app/publicaciones/mecenazgos-y-preventas">Crowker en Role+</a></li>
        <li>2026/04/14 - <a href="https://piedrapapeld20.com/09-en-el-cruce-no-gires-a-la-derecha/">PiedraPapelD20 en su blog</a></li>
        <li>2026/04/16 - <a href="https://www.youtube.com/live/_UTBeN8Lpp0?t=2258s">Turbiales en su canal de Youtube</a></li>
        <li>2026/04/24 - El canal de <a href="https://www.youtube.com/watch?v=7Nd_KpYuob4&t=300s">El Archivo de George</a> cuando hable va de nuevos mecenazgos y preventas va a empezar a dar datos de proeyctos sin entregar usando los datos de esta web.</li>
        <li>2026/05/02 - En el <a href="https://sayko2k20.wordpress.com/2026/05/02/screamsheet-mayo-de-2026-roletarios-del-mundo-unios/">blog de Sayko</a> hablan de la página y han decidido que cuando mencionen de mecenazgos, hablen de la editorial, si su actividad es cuestionable.</li>
        <li>2026/05/04 - En el blog <a href="https://www.elcaballeroperdedor.com/links.html">El caballero perdedor</a> nos hacen referencia en sus enlaces recomendados.</li>
    </ul>
    <p>Si encontráis más opiniones y críticas podéis usar el email anterior para pasármelas y que pueda ponerlas aquí.</p>
    <h3>Futuras mejoras</h3>
    <ul>
        <li>Mostrar el número de libros que tiene asociado cada mecenazgo.</li>
        <li>Marcar mecenazgos con mejoras de accesibilidad. <em>Sugerida por Pau Blackonion</em></li>
        <li>Marcar mecenazgos que ofrecen pagar más a los autores como strech goals. <em>Sugerido por Pau Blackonion</em></li>
        <!--  creo que de interés tambien saber cosas como: hay corrector? El autor/traductor y el corrector son la misma persona? la imprenta está en españa? Usa IA? (la cual implica tambien "ha rectificado y dejado de usar IA?) -->
    </ul>
    <h3>Agradecimientos</h3>
    <ul>
        <li><a href="https://roldelos90.blogspot.com/" target="_blank">Rol de los 90</a> por sus resúmenes anuales de mecenazgos.</li>
        <li><a href="https://web.archive.org/web/20230326212232/https://roltrasos.info/preventas" target="_blank">Roltrasos</a> por la información que he podido constratar con su web.</li>
        <li><a href="https://web.archive.org/" target="_blank">archive.org</a> por guardar copias de la webs de las preventas de las editoriales y poder consultar fechas aunque las hayan borrado o editado.</a>
    </ul>
    <h3>Código abierto</h3>
    <p>Todo el código de la web puedes encontrarlo en <a href="https://github.com/gwannon/MecenazgosGoogleSheet" target="_blank">GitHub</a> con licencia GNU General Public License v3.0</a>.</p>
    <style>
        <?php echo file_get_contents(__DIR__ . '/inc/style.css'); ?>
    </style>
    <script>
        <?php echo file_get_contents(__DIR__ . '/inc/general.js'); ?>
    </script>
</body>
</html>
<?php $html = ob_get_clean();
saveCache($html, $csv);
echo $html;