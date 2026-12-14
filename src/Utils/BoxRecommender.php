<?php
namespace manubox\Utils;

/**
 * Recommande la box adaptée à un volume de chargement.
 */
class BoxRecommender
{
    /**
     * Recommande la plus petite box pouvant contenir le volume.
     * Renvoie un tableau vide si aucune box seule ne suffit.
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