<?php

return [

    'default' => 'default',

    'configs' => [
        'default' => [
            'HTML.Allowed' => 'p,br,strong,em,a[href|title|target|rel],ul,ol,li,h2,h3,h4,h5,h6,blockquote,pre,code,span[class],div[class],img[src|alt|title|width|height|class],hr,sub,sup,table[class],thead,tbody,tr,th[scope],td[colspan|rowspan],abbr[title],del,ins,small,s',
            'HTML.AllowedElements' => null,
            'HTML.ForbiddenElements' => ['script', 'style', 'iframe', 'frame', 'object', 'embed', 'applet', 'form', 'input', 'textarea', 'select', 'button', 'label', 'fieldset', 'legend', 'optgroup', 'option', 'noscript', 'canvas', 'map', 'area', 'base', 'link', 'meta', 'title', 'head'],
            'CSS.AllowedProperties' => 'text-align,color,background-color,font-size,font-weight,font-style,margin-left,margin-right,padding-left,padding-right,width,max-width,height,border',
            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.RemoveEmpty' => true,
            'HTML.TargetBlank' => true,
            'HTML.Nofollow' => true,
            'Core.CollectErrors' => false,
            'Attr.AllowedFrameTargets' => ['_blank', '_self', '_top'],
            'Attr.EnableID' => false,
            'URI.DisableExternalResources' => false,
            'URI.AllowedSchemes' => ['http' => true, 'https' => true, 'mailto' => true, 'tel' => true],
            'Output.FlashCompat' => false,
            'Filter.YouTube' => false,
        ],
    ],

];
