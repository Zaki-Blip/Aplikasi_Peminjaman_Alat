<?php

namespace App\Filament\Resources\Students\Schemas;

use App\Models\Student;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Siswa')
                    ->description('Informasi pribadi dan akun siswa.')
                    ->icon('heroicon-o-academic-cap')
                    ->schema([
                        Select::make('user_id')
                            ->required()
                            ->label('Nama Siswa')
                            ->relationship('user', 'name', fn ($query) => $query->role('student'))
                            ->searchable()
                            ->disableOptionWhen(function (string $value, ?Student $record) {
                                return Student::where('user_id', $value)
                                    ->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();
                            })
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Nama')
                                    ->required(),
                                TextInput::make('email')
                                    ->label('Alamat Email')
                                    ->email()
                                    ->unique(ignoreRecord: true)
                                    ->required(),
                                Select::make('roles')
                                    ->relationship('roles', 'name')
                                    ->multiple()
                                    ->preload()
                                    ->label('Peran')
                                    ->searchable(),
                                DateTimePicker::make('email_verified_at')
                                    ->label('Waktu Verifikasi Email'),
                                TextInput::make('password')
                                    ->label('Kata Sandi')
                                    ->password()
                                    ->required(),
                            ]),
                        TextInput::make('nisn')
                            ->unique(ignoreRecord: true)
                            ->validationMessages(['unique' => 'NISN sudah terdaftar.'])
                            ->label('NISN')
                            ->placeholder('10 digit nomor induk siswa nasional')
                            ->required(),
                        Select::make('classroom_id')
                            ->label('Kelas')
                            ->required()
                            ->relationship('classroom', 'name')
                            ->searchable(),
                        Select::make('gender')
                            ->required()
                            ->label('Jenis Kelamin')
                            ->options([
                                'male' => 'Laki-laki',
                                'female' => 'Perempuan',
                            ]),
                        TextInput::make('phone_number')
                            ->tel()
                            ->label('Nomor Telepon')
                            ->placeholder('08xxxxxxxxxx')
                            ->required(),
                        TextArea::make('address')
                            ->label('Alamat')
                            ->default(null)
                            ->columnSpanFull(),
                        FileUpload::make('profile_picture')
                            ->image()
                            ->imageEditor()
                            ->imageResizeTargetWidth('300')
                            ->imageResizeTargetHeight('300')
                            ->imageResizeMode('cover')
                            ->visibility('public')
                            ->label('Foto Profil')
                            ->directory('Students')
                            ->default(null)
                            ->disk('public')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
