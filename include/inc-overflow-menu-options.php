<?php

	function overflowOptions($options, $comicDirectory) {
		$overflowOptions = [];
		foreach ($options as $option) {
			switch ($option) {
				case 'public':
					$overflowOptions[] = '<span data-option="setPrivate" data-comic-directory="' . $comicDirectory . '" class="overflow-option hide-element"><img class="icon-overflow-menu" src="media/lock.svg">Set Private</span>';
					$overflowOptions[] = '<span data-option="setPublic" data-comic-directory="' . $comicDirectory . '" class="overflow-option"><img class="icon-overflow-menu" src="media/lock-open.svg">Set Public</span>';
					break;

				case 'private':
					$overflowOptions[] = '<span data-option="setPrivate" data-comic-directory="' . $comicDirectory . '" class="overflow-option"><img class="icon-overflow-menu" src="media/lock.svg">Set Private</span>';
					$overflowOptions[] = '<span data-option="setPublic" data-comic-directory="' . $comicDirectory . '" class="overflow-option hide-element"><img class="icon-overflow-menu" src="media/lock-open.svg">Set Public</span>';
					break;
				
				case 'duplicate':
					$overflowOptions[] = '<span data-option="duplicate" data-comic-directory="' . $comicDirectory . '" class="overflow-option"><img class="icon-overflow-menu" src="media/copy.svg">Duplicate</span>';
					break;
				
				case 'export':
					$overflowOptions[] = '<span data-option="export" data-comic-directory="' . $comicDirectory . '" class="overflow-option"><img class="icon-overflow-menu" src="media/download.svg">Export</span>';
					break;
				
				case 'delete':
					$overflowOptions[] = '<span data-option="delete" data-comic-directory="' . $comicDirectory . '" class="overflow-option"><img class="icon-overflow-menu" src="media/delete.svg">Delete</span>';
					break;
			}
		}

		return $overflowOptions;
	}

?>