<?php

/* ========== PORTFOLIO PAGE ========== */
$portfolios = \Portfolio::all('created_at DESC');
$temoignages = array_slice(\Commentaire::approved(), 0, 4);