<?php
defined('ABSPATH') || exit;

// Bound the actual JSON data sent to the answer call, including escaped Unicode.
function goat_askme_pack_answer($question, $history, $documents, $titles, &$stats) {
    $size = static function($v) { return strlen(wp_json_encode($v)); };
    $input = ['question'=>$question,'history'=>$history,'documents'=>$documents];
    $stats = ['original_bytes'=>$size($input),'excerpted'=>false];
    $limit = 96000;
    if ($stats['original_bytes'] <= $limit) {
        $stats['sent_bytes']=$stats['original_bytes'];
        return $input;
    }
    $stats['excerpted']=true;
    while ($history && $size($history)>10000) array_shift($history);
    $input['history']=$history;
    $input['documents']=[];
    $query=$question.' '.($history ? (end($history)['question'] ?? '') : '');
    preg_match_all('/[a-z0-9][a-z0-9_.-]+|(?=(\p{Han}{2}))/iu',strtolower($query),$matches);
    $words=array_slice(array_values(array_diff(array_unique(array_merge($matches[0],$matches[1])),
        ['', 'the','is','are','and','how','what','can','does','do','of','in','on','to','for','have','you','it','my','so','this','that','with'])),0,48);
    $rank = static function($text) use ($words) {
        $score=0;
        foreach ($words as $word) if (stripos($text,$word)!==false) $score++;
        return $score;
    };
    $pool=[];
    foreach ($documents as $id=>$body) {
        if (!is_string($body) || trim($body)==='') continue;
        preg_match_all('/.{1,640}/us',$body,$pieces);
        $chunks=[];
        foreach ($pieces[0] as $i=>$piece) {
            $chunks[]=['i'=>$i,'text'=>$piece,'score'=>$rank($piece)];
        }
        usort($chunks,static function($a,$b){return ($b['score']<=>$a['score']) ?: ($a['i']<=>$b['i']);});
        $pool[$id]=['weight'=>($chunks[0]['score']??0)+$rank($titles[$id]??''),'chunks'=>$chunks];
    }
    uasort($pool,static function($a,$b){return $b['weight']<=>$a['weight'];});
    $left=$limit-$size($input)-16;
    // Reserve space for each article opening, then alternate ranked passages.
    $chosen=[];
    foreach ([true,false] as $opening) {
        for ($round=0; $left>32; $round++) {
            $found=false;
            foreach ($pool as $id=>$item) {
                if ($opening) {
                    if (!isset($titles[$id])) continue;
                    preg_match('/^.{1,300}/us',$documents[$id],$m);
                    $chunk=['i'=>0,'text'=>$m[0]??''];
                } else {
                    if (!isset($item['chunks'][$round])) continue;
                    $chunk=$item['chunks'][$round];
                }
                $found=true;
                $cost=$size($chunk['text'])+$size($id)+16;
                if ($cost>$left) continue;
                $chosen[$id][$chunk['i']]=$chunk['text'];
                $left-=$cost;
            }
            if ($opening || !$found) break;
        }
    }
    foreach ($chosen as $id=>$pieces) {
        ksort($pieces);
        $input['documents'][$id]=implode("\n[… ]\n",$pieces);
    }
    $stats['sent_bytes']=$size($input);
    $stats['included_ids']=array_keys($input['documents']);
    return $input;
}
