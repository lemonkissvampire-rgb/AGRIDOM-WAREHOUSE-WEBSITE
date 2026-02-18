<?php

/**
 * VGS Related Field Generator Module
 *
 *
 * @package        VGSRelatedFields Module
 * @author         Conrado Maggi - www.vgsglobal.com
 * @license        vTiger Public License.
 * @version        Release: 1.0
 */

class Vtiger_CompressAndValidateFile_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {
        $compressedFile = [];

        if (isset($_FILES['uploaded_image'])) {
            $file = $_FILES['uploaded_image'];
            $tmpName = $file['tmp_name'];
            $type = $file['type'];
            $originalName = $file['name'];

            if ($type === 'image/png') {
                $img = imagecreatefrompng($tmpName);
                imagepng($img, $tmpName, 9);
                imagedestroy($img);
            } elseif ($type === 'image/jpeg') {
                $img = imagecreatefromjpeg($tmpName);
                imagejpeg($img, $tmpName, 80); // Compress JPEG
                imagedestroy($img);
            }

            $compressedSize = filesize($tmpName);

            $compressedFile = ['status'   => 'success',
                               'fileSize' => $compressedSize,
                               'fileName' => $originalName];
        }

        $response = new Vtiger_Response();
        $response->setResult($compressedFile);
        $response->emit();
    }
}
