<?php
namespace manubox\Utils;

/**
 * Recommande la ou les box capables de contenir le volume du chargement.
 */

class BoxRecommender
{
    /**
     * Recommande la plus petite box qui convient, ou deux box si une seule ne suffit pas.
     * Renvoie un tableau vide si même deux box ne suffisent pas.
     *
     * @param Box[] $boxes
     * @return Box[]
     */
    public function recommend(float $volume, array $boxes): array
    {
        if (empty($boxes)) {
            return [];
        }

        usort($boxes, function ($boxA, $boxB) {
            return $boxA->getVolumeM3() <=> $boxB->getVolumeM3();
        });

        foreach ($boxes as $box) {
            if ($box->canContain($volume)) {
                return [$box];
            }
        }

        $largestBox = end($boxes);
        $remainingVolume = $volume - $largestBox->getVolumeM3();

        foreach ($boxes as $box) {
            if ($box->canContain($remainingVolume)) {
                return [$largestBox, $box];
            }
        }
        return [];
    }
}