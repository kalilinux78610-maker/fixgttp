<?php
function readDocx($filename) {
    $zip = new ZipArchive();
    if ($zip->open($filename) === true) {
        if (($index = $zip->locateName('word/document.xml')) !== false) {
            $data = $zip->getFromIndex($index);
            $zip->close();
            
            $doc = new DOMDocument();
            $doc->loadXML($data, LIBXML_NOENT | LIBXML_XINCLUDE | LIBXML_NOERROR | LIBXML_NOWARNING);
            $paragraphs = $doc->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'p');
            
            $html = "";
            foreach ($paragraphs as $p) {
                $text = "";
                $texts = $p->getElementsByTagNameNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 't');
                foreach ($texts as $t) {
                    $text .= $t->nodeValue;
                }
                if (trim($text) != '') {
                    $html .= "<p>" . htmlspecialchars($text) . "</p>\n";
                }
            }
            return $html;
        }
    }
    return "Error opening file.";
}
echo readDocx('S:\\gttp-backend\\GTTP_Privacy_Policy.docx');
