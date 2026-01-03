Nouvelle réservation sur AutoDrive !

Client : {{ $reservation->full_name }}
Email  : {{ $reservation->email }}
Véhicule : {{ $reservation->vehicle->brand }} {{ $reservation->vehicle->model }}
Dates : {{ $reservation->start_date }} → {{ $reservation->end_date }}
Statut : {{ $reservation->status }}
